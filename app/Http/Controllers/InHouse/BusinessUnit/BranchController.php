<?php

namespace App\Http\Controllers\InHouse\BusinessUnit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BusinessUnit\Branch;

class BranchController extends Controller
{
  public function show(Request $request)
  {
    $branch = Branch::with(['company','company.business_unit'])->find($request->id);

    return response()->success($branch, 'success');
  }
}
