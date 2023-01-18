<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;

use App\Exports\z010\DocumentsExport;

use App\Models\DocumentArchive\Audit\GroupModel;
use App\Models\DocumentArchive\Audit\TransactionModel;

use Carbon\Carbon;
use Auth;
use Excel;

class GroupController extends Controller
{
  private $ObjectSuffix = '';

  private $Group_View = '0';
  private $Group_New = '0';
  private $Group_Update = '0';
  private $Group_Remove = '0';
  private $Group_PrintInPDF = '0';
  private $Group_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10010200A') as Group_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10010200B') as Group_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10010200C') as Group_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10010200D') as Group_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10010200E') as Group_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10010200F') as Group_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Group_View =  $row->Group_View;
      $this->Group_New = $row->Group_New;
      $this->Group_Update = $row->Group_Update;
      $this->Group_Remove = $row->Group_Remove;
      $this->Group_PrintInPDF = $row->Group_PrintInPDF;
      $this->Group_ExportToExcel = $row->Group_ExportToExcel;
      break;
    }
  }

  public function index(Request $request, $status = '')
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Audit.Group.groups'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Group_New'=>$this->Group_New
            ,'Group_Update'=>$this->Group_Update
          )
        );
      }else{
        // set Filter
        $store_code = trim(isset($request->store_code) ? $request->store_code : '');
        $document_type = trim(isset($request->document_type) ? $request->document_type : '');
        $month_year = trim(isset($request->month_year) ? $request->month_year : '');
        $location = trim(isset($request->location) ? $request->location : '');

        // get data
        $groups = GroupModel::with([
                  'branch', 'document_type', 
                  'transactions:transaction_id,reference_number,reference_date,submitted_by,received_by,remarks'
                ])
                ->when(!empty($store_code), function ($query) use ($store_code){
                  $query->whereHas('branch', function ($query) use ($store_code) {
                    $query->where('new_bchdept_code','like','%'.$store_code.'%');
                  });
                })
                ->when(!empty($document_type), function ($query) use ($document_type){
                  $query->whereHas('document_type', function ($query) use ($document_type) {
                    $query->where('LibCode',$document_type);
                  });
                })
                ->when(!empty($month_year), function ($query) use ($month_year){
                  $query->whereBetween('month_year',[Carbon::parse($month_year)->startOfMonth()->format('Y-m-d H:i:s'), Carbon::parse($month_year)->endOfMonth()->format('Y-m-d H:i:s')]);
                })
                ->when(!empty($status), function ($query) use ($status){
                  $query->where('status',$status);
                })
                ->when(!empty($location), function ($query) use ($location){
                  $query->where('location',$location);
                })
                ->when(empty($store_code), function ($query) {
                  $query->take(1000);
                })->get();

        return response()->success($groups, 'Success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function export() 
  {
    return Excel::download(new DocumentsExport, 'document_archive.xlsx');
  }

  public function export_view() 
  {
    $documents = GroupModel::select([
            'group_id',
            'month_year',
            'location',
            'datecreated',
            'branch_code',
            'document_type_libcode'
          ])
          ->with([
            'branch:id,bu_code_alpha,new_bchdept_code,name',
            'document_type:LibCode,Description',
            'transactions:transaction_id,reference_number'
          ])
          ->get();

    // dd($documents->first());
    return view('exports.excel.z010.documents')->with(compact('documents'));
  }
}

// 'upvotes as upvotes_count' => function ($query) {
//    $query->where('upvotes_count', '>', 5);
// }]
