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
      // // set Filter
      // $date_start = (!empty(trim($request->date_start))) ? Carbon::parse($request->date_start) : Carbon::now();
      // $date_end = (!empty(trim($request->date_end))) ? Carbon::parse(trim($request->date_end)) : Carbon::now();
      
      // // get data
      // $transactions = Transaction::select('id','reference_number','reference_date','remarks','received_by','submitted_by')
      //     ->when(!empty(trim($request->reference_number)), function ($query) use ($request) { return $query->where('reference_number' ,'like', '%'.trim($request->reference_number).'%'); })
      //     ->whereBetween('reference_date', [$date_start->startOfDay()->format('Y-m-d H:i:s'), $date_end->endOfDay()->format('Y-m-d H:i:s')])
      //     ->orderBy('created_at', 'desc')
      //     ->get();

      // return response()->str_success($transactions, 'success');



      $batches = Batch::select('id','reference_number','reference_date','remarks','received_by','submitted_by')
          ->withCount('attachments')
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


