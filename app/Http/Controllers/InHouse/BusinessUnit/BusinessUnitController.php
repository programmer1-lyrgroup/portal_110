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
      else return response()->success(BusinessUnit::with(['companies.branches'])->get(), 'success');
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request, $id)
  {
    return response()->success(BusinessUnit::find($request->id), 'success');
  }

  public function z010v1_attaching_document_types(Request $request)
  {
    $business_unit = BusinessUnit::find($request->id);
    $business_unit->doctypes()->sync($request->doctypes);

    return response()->success($business_unit, 'Success');
  }

  public function z010_document_attached(Request $request, $bu_id)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Tool.document_attached', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix(), 'business_unit' => BusinessUnit::find($bu_id) ) );  
    else {
      $business_unit = BusinessUnit::with('z010_document_attachments')->find($bu_id);
      return response()->str_success($business_unit, 'succss');
    }
  }

  public function z010_attaching_document_attachments(Request $request)
  {
    $business_unit = BusinessUnit::find($request->bu_id);
    $business_unit->z010_document_attachments()->sync($request->attachment_ids);

    return response()->success($business_unit, 'Success');
  }

 
}
