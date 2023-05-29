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
      if($request->init_page == true) return view('system.z005_Business_Unit.BusinessUnit.business_units', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      else return response()->success(BusinessUnit::with(['companies.branches','doctypes'])->get(), 'success');
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request)
  {
    return response()->success(BusinessUnit::with(['doctypes'])->find($request->id), 'success');
  }

  public function z010_attaching_document_types(Request $request)
  {
    $business_unit = BusinessUnit::find($request->id);
    $business_unit->doctypes()->sync($request->doctypes);

    return response()->success($business_unit, 'Success');
  }

  public function z010_get_document_attachments(BusinessUnit $bu_id)
  {
    return response()->str_success($bu_id->z010_document_attachments()->get());
  }

 
}
