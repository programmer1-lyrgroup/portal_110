<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit\External;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Models\DocumentArchive\Audit\External\BusinessUnitModel;

class BusinessUnitController extends Controller
{
  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
        return view('in_house.DocumentArchive.Audit.BusinessUnit.business_units', compact('ObjectSuffix'));
      }else{
        $business_units = BusinessUnitModel::with('doctypes:LibCode')->distinct()->orderBy('business_unit')->get(['business_unit','bu_code','bu_code_alpha']);

        return response()->success($business_units, 'Success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request, $bu_code = null)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
        return view('in_house.DocumentArchive.Audit.BusinessUnit.business_unit_details', compact('ObjectSuffix', 'bu_code'));
      }else{
        // $business_unit = BusinessUnitModel::select(['bu_code','bu_code_alpha','business_unit'])->with('doctypes')->find($bu_code);
        $business_unit = BusinessUnitModel::find($bu_code);

        return response()->success($business_unit, 'Success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function attach_doctypes(Request $request)
  {
    $business_unit = BusinessUnitModel::where('bu_code', $request->bu_code)->first();
    $business_unit->doctypes()->sync($request->doctypes);

    return response()->success($business_unit, 'Success');
  }
}
