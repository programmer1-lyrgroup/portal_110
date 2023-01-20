<?php

namespace App\Http\Controllers\InHouse\BusinessUnit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Models\BusinessUnit\BusinessUnit;

class BusinessUnitController extends Controller
{
  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        return view('system.z005_Business_Unit.BusinessUnit.business_units', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      }else{
        // // set Filter
        // $rr_number = (isset($request->rr_number)) ? $request->rr_number : '';
        // $type = (isset($request->type)) ? $request->type : '';
        // $received_by = (isset($request->received_by)) ? $request->received_by : '';
        // $submitted_by = (isset($request->submitted_by)) ? $request->submitted_by : '';
        // $date_from = (isset($request->date_from)) ? Carbon::parse($request->date_from)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        // $date_to = (isset($request->date_to)) ? Carbon::parse($request->date_to)->endOfDay() : Carbon::now()->endOfMonth()->endOfDay();

        // // get data
        // $transactions = TransactionModel::withCount(['groups'])
        //     ->with([
        //       'groups',
        //       'groups.comment',
        //       'groups.branch:new_bchdept_code,branch_dept,business_unit,bu_code_alpha,company',
        //       'groups.document_type:LibCode,Description'
        //     ])
        //     // ->where('reference_number','like','%'.trim($rr_number).'%')
        //     // ->where('type','like','%'.trim($type).'%')
        //     // ->where('received_by','like','%'.trim($received_by).'%')
        //     // ->where('submitted_by','like','%'.trim($submitted_by).'%')
        //     // ->whereBetween('datecreated',[trim($date_from), trim($date_to)])
        //     ->get();

        $business_units = BusinessUnit::with('companies.branches')->get();

        return response()->success($business_units, 'success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request)
  {
    return response()->success(BusinessUnit::with(['doctypes'])->find($request->id), 'success');
  }
}
