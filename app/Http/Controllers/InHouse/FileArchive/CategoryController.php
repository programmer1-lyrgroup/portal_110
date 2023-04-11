<?php

namespace App\Http\Controllers\InHouse\FileArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function store(Request $request)
  {
    // unfinalized mind 
    return response()->str_success($request->all());
  }
}
