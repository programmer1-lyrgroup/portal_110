<?php

namespace App\Http\Controllers\InHouse\Manufacturing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

class PartsCatalogueController extends Controller
{
  public function index()
  { 
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    return view('in_house.Manufacturing.PartsCatalogue.catalogues', compact('ObjectSuffix'));
  }

  public function show(Request $request, $catalogue_id)
  {
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $catalogue_id = $catalogue_id;
    return view('in_house.Manufacturing.PartsCatalogue.catalogue_details', compact('ObjectSuffix','catalogue_id'));
  }

  public function store(Request $request)
  {

  }
}
