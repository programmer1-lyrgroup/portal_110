<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

class ToolController extends Controller
{
  public function index(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Tool.tools', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()));
    else return;
  }
}
