<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

class TransactionController extends Controller
{
  public function store(Request $request, $document_id = '')
  {
    $ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();

    return view('in_house.DocumentArchive.HeadOffice.Transaction.Form.CreateRUD_document_entry', compact('ObjectSuffix','document_id'));
  }
}
