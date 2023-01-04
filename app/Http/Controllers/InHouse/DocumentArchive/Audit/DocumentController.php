<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

use App\Models\DocumentArchive\Audit\DocumentModel;

class DocumentController extends Controller
{
  private $ObjectSuffix = '';

  private $Document_View = '0';
  private $Document_New = '0';
  private $Document_Update = '0';
  private $Document_Remove = '0';
  private $Document_PrintInPDF = '0';
  private $Document_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10010100A') as Document_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10010100B') as Document_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10010100C') as Document_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10010100D') as Document_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10010100E') as Document_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10010100F') as Document_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Document_View =  $row->Document_View;
      $this->Document_New = $row->Document_New;
      $this->Document_Update = $row->Document_Update;
      $this->Document_Remove = $row->Document_Remove;
      $this->Document_PrintInPDF = $row->Document_PrintInPDF;
      $this->Document_ExportToExcel = $row->Document_ExportToExcel;
      break;
    }
  }

  public function index(Request $request, $type = null)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Audit.Document.documents'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Document_New'=>$this->Document_New
            ,'Document_Update'=>$this->Document_Update
          )
        );  
      }else{
        $documents = DocumentModel::select('document_id','group_id','status','reference_name','reference_number','lastupdate')
              ->with('group:group_id,name,location')
              ->where('status','like','%'.$type.'%')
              ->take(10000)
              ->get();
        return response()->success($documents, 'success'); 
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }
}
