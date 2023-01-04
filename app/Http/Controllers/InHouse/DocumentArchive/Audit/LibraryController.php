<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DocumentArchive\Audit\LibraryModel;

class LibraryController extends Controller
{
  public function document_types()
  {
    $doctypes = LibraryModel::select('LibCode','Description')->where('GroupNo',1)->orderBy('Description','ASC')->get();

    return response()->success($doctypes, 'success');
  }
}
