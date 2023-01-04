<?php

namespace App\Http\Controllers\InHouse\Manufacturing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

class JobOrderController extends Controller
{
  public function index()
  {
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    return view('in_house.Manufacturing.JobOrder.requests', compact('ObjectSuffix'));
  }
}
