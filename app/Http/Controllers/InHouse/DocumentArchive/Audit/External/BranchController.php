<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit\External;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DocumentArchive\Audit\External\BranchModel;

class BranchController extends Controller
{
  public function branches(Request $request)
  {
    $data = BranchModel::select([
        'id',
        'bu_code',
        'bu_code_alpha',
        'business_unit',
        'co_code',
        'company',
        'bchdept_code',
        'new_bchdept_code',
        'branch_dept'
      ])->orderBy('bu_code')->get();

    return response()->success($data, 'success');
  }

}

