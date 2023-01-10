<?php

namespace App\Http\Controllers\InHouse\BusinessUnit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BusinessUnit\Company;

class CompanyController extends Controller
{
  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        return view('system.z005_Business_Unit.BusinessUnit.companies', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      }else{
        // set Filter

        // get data
        $companies = Company::with('business_unit','branches')->get();

        return response()->success($companies, 'success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }
}
