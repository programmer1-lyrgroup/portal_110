<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Exports\z010\DocumentsExport;

use App\Models\z010_DocumentArchive\Batch;

use Excel;

class BatchController extends Controller
{
  public function index(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Batch.batches', array('ObjectSuffix'=> HTMLObjectSuffix::get_HTMLObjectSuffix()));
    else{
      $batches = Batch::withCount('attachments')
          ->with([
            'branch:id,new_bchdept_code,name,company_id',
            'branch.company:id,name,business_unit_id',
            'branch.company.business_unit:id,bu_code_alpha',
            'locations:id,name'
          ])->take(100)->get();

      return response()->str_success($batches, 'success');
    }
  }

  public function export_excel_document_summary()
  {
    return Excel::download(new DocumentsExport, 'documents_summary.xlsx');
  }

  public function view_excel_document_summary()
  {
    $documents = Batch::getReportDocumentSummary();

    return view('exports.excel.z010.document_summary', compact('documents'));
  }
}


