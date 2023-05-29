<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\z010_DocumentArchive\DocumentType;

class DocumentTypeController extends Controller
{
  public function index()
  {
    return response()->str_success(DocumentType::select('id', 'description')->where('active', 1)->get());
  }
}
