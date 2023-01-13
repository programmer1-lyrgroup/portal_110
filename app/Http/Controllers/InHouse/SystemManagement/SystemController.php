<?php

namespace App\Http\Controllers\InHouse\SystemManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Models\SystemManagement\System;

class SystemController extends Controller
{
  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if ($request->init_page == true) return view('system.z009_System_Management.System.systems', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      else return response()->success(System::all(), 'success');
    } else {
      return response()->error('Bad Access!');
    }
  }
}
