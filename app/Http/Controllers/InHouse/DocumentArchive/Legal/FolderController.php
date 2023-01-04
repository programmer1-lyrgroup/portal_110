<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Carbon\Carbon;
use Auth;

use App\Models\DocumentArchive\Legal\GroupModel;

class FolderController extends Controller
{
  private $ObjectSuffix = '';

  private $Folder_View = '0';
  private $Folder_New = '0';
  private $Folder_Update = '0';
  private $Folder_Remove = '0';
  private $Folder_PrintInPDF = '0';
  private $Folder_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10020200A') as Folder_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020200B') as Folder_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020200C') as Folder_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020200D') as Folder_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020200E') as Folder_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020200F') as Folder_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Folder_View =  $row->Folder_View;
      $this->Folder_New = $row->Folder_New;
      $this->Folder_Update = $row->Folder_Update;
      $this->Folder_Remove = $row->Folder_Remove;
      $this->Folder_PrintInPDF = $row->Folder_PrintInPDF;
      $this->Folder_ExportToExcel = $row->Folder_ExportToExcel;
      break;
    }
  }

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Legal.Folder.folders'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Folder_New'=>$this->Folder_New
            ,'Folder_Update'=>$this->Folder_Update
          )
        );  
      }else{
        $groups = GroupModel::with(['buyers:id,group_id,name'])
              ->when(!empty(trim($request->folder_name)), function ($query) use ($request){
                $query->where('name','like','%'.$request->folder_name.'%');
              })
              ->when(!empty(trim($request->seller_name)), function ($query) use ($request){
                $query->where('seller','like','%'.$request->seller_name.'%');
              })
              ->when(!empty(trim($request->status)), function ($query) use ($request){
                $query->where('status','like','%'.$request->status.'%');
              })
              ->when(!empty(trim($request->created_from)) && !empty(trim($request->created_to)), function ($query) use ($request){
                $query->whereBetween('datecreated',[trim($request->created_from), trim($request->created_to)]);
              })
              ->get();

        return response()->success($groups, 'mnesasu cs');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request, $folder_id)
  {
    if($request->isMethod('post')){
      if($request->init_page) return view('in_house.DocumentArchive.Legal.Folder.folder_details', array('ObjectSuffix'=>$this->ObjectSuffix, 'folder_id' => $folder_id));  
      else return response()->success(GroupModel::with('buyers', 'documents')->find($request->folder_id), '');
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }
}
