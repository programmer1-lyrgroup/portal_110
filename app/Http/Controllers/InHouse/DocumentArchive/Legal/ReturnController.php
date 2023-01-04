<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

class ReturnController extends Controller
{
  private $ObjectSuffix = '';

  private $Return_View = '0';
  private $Return_New = '0';
  private $Return_Update = '0';
  private $Return_Remove = '0';
  private $Return_PrintInPDF = '0';
  private $Return_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10020303A') as Return_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020303B') as Return_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020303C') as Return_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020303D') as Return_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020303E') as Return_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020303F') as Return_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Return_View =  $row->Return_View;
      $this->Return_New = $row->Return_New;
      $this->Return_Update = $row->Return_Update;
      $this->Return_Remove = $row->Return_Remove;
      $this->Return_PrintInPDF = $row->Return_PrintInPDF;
      $this->Return_ExportToExcel = $row->Return_ExportToExcel;
      break;
    }
  }

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Legal.Return.returns'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Return_New'=>$this->Return_New
            ,'Return_Update'=>$this->Return_Update
          )
        );  
      }else{
        // code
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
