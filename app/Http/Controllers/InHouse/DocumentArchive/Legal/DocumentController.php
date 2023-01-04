<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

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
        portal.fn_genapp_has_access('$lvEMPID', '10020100A') as Document_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020100B') as Document_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020100C') as Document_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020100D') as Document_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020100E') as Document_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020100F') as Document_ExportToExcel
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

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Legal.Document.documents'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Document_New'=>$this->Document_New
            ,'Document_Update'=>$this->Document_Update
          )
        );  
      }else{
        // $date_from = Carbon::parse($request->date_from);
        // $date_to = Carbon::parse($request->date_to);

        // session(['incoming_date_from' => $date_from]);
        // session(['incoming_date_to' => $date_to]);
        // session(['incoming_rr_number' => $request->rr_number]);

        // $incomings = IncomingModel::withCount('documents')
        //       ->with('branch','responsible:EMPID,FIRSTNAME,LASTNAME')
        //       // ->with('branch:bchdept_code,branch_dept','responsible:EMPID,FIRSTNAME,LASTNAME')
        //       ->whereBetween('datecreated',[$date_from, $date_to])
        //       ->where('rr_number','like','%'.$request->rr_number.'%')
        //       ->get();

        // return response()->json([
        //       'Level'=>'success',
        //       'Message'=>'success',
        //       'data'=>$incomings
        //     ]);
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show($value='')
  {
    // code...
  }

  public function store($value='')
  {
    // code...
  }

  public function update($value='')
  {
    // code...
  }
}
