<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

class BorrowController extends Controller
{
  private $ObjectSuffix = '';

  private $Borrow_View = '0';
  private $Borrow_New = '0';
  private $Borrow_Update = '0';
  private $Borrow_Remove = '0';
  private $Borrow_PrintInPDF = '0';
  private $Borrow_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10020302A') as Borrow_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020302B') as Borrow_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020302C') as Borrow_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020302D') as Borrow_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020302E') as Borrow_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020302F') as Borrow_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Borrow_View =  $row->Borrow_View;
      $this->Borrow_New = $row->Borrow_New;
      $this->Borrow_Update = $row->Borrow_Update;
      $this->Borrow_Remove = $row->Borrow_Remove;
      $this->Borrow_PrintInPDF = $row->Borrow_PrintInPDF;
      $this->Borrow_ExportToExcel = $row->Borrow_ExportToExcel;
      break;
    }
  }

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Legal.Borrow.borrows'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Borrow_New'=>$this->Borrow_New
            ,'Borrow_Update'=>$this->Borrow_Update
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
