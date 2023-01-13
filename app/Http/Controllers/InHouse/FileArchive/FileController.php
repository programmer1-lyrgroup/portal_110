<?php

namespace App\Http\Controllers\InHouse\FileArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BusinessUnit\Branch;
use App\Models\FileArchive\File;

class FileController extends Controller
{
  public function branches(Request $request, $file_id)
  {
    return response()->success(File::find($file_id)->branches);
  }

  public function attach_branches(Request $request)
  {
    $file = File::find($request->file_id);

    foreach($request->branches as $branch) {
      $file->branches()->syncWithoutDetaching(Branch::where('new_bchdept_code', $branch)->get());
    }
    
    return response()->success($file);
  }
}
