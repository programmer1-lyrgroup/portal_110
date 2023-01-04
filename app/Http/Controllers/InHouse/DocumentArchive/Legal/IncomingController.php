<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

class IncomingController extends Controller
{
  private $ObjectSuffix = '';

  private $Incoming_View = '0';
  private $Incoming_New = '0';
  private $Incoming_Update = '0';
  private $Incoming_Remove = '0';
  private $Incoming_PrintInPDF = '0';
  private $Incoming_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10020301A') as Incoming_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301B') as Incoming_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301C') as Incoming_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301D') as Incoming_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301E') as Incoming_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301F') as Incoming_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Incoming_View =  $row->Incoming_View;
      $this->Incoming_New = $row->Incoming_New;
      $this->Incoming_Update = $row->Incoming_Update;
      $this->Incoming_Remove = $row->Incoming_Remove;
      $this->Incoming_PrintInPDF = $row->Incoming_PrintInPDF;
      $this->Incoming_ExportToExcel = $row->Incoming_ExportToExcel;
      break;
    }
  }

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Legal.Incoming.incomings'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Incoming_New'=>$this->Incoming_New
            ,'Incoming_Update'=>$this->Incoming_Update
          )
        );  
      }else{
        // $date_from = Carbon::parse($request->date_from);
        // $date_to = Carbon::parse($request->date_to);

        // session(['incoming_date_from' => $date_from]);
        // session(['incoming_date_to' => $date_to]);
        // session(['incoming_rr_number' => $request->rr_number]);

        // $incomings = IncomingModel::withCount('Incomings')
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
