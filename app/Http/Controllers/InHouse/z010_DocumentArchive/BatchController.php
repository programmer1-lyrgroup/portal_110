<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Exports\z010\DocumentsExport;

use App\Models\z010_DocumentArchive\Batch;

use Carbon\Carbon;
use Excel;

class BatchController extends Controller
{
  public function index(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Batch.batches', array('ObjectSuffix'=> HTMLObjectSuffix::get_HTMLObjectSuffix()));
    else{
      // set Filters
      $document_date = (!empty(trim($request->document_date))) ? Carbon::parse($request->document_date) : false;
      $date_start = (!empty(trim($request->date_start))) ? Carbon::parse($request->date_start) : Carbon::now()->subMonth();
      $date_end = (!empty(trim($request->date_end))) ? Carbon::parse(trim($request->date_end)) : Carbon::now();

      // get data
      $batches = Batch::select('id','branch_id','name','document_type','document_date','status')
        ->withCount('attachments')
        ->with([
          'branch:id,new_bchdept_code,name,company_id',
          'branch.company:id,business_unit_id,name',
          'branch.company.business_unit:id,bu_code_alpha,name',
          'locations:id,name'
        ])
        ->when(!empty(trim($request->location_name)), function ($query) use ($request) {
          return $query->whereHas('locations', function ($query) use ($request) {
            return $query->where('name' ,'like', '%'.trim($request->location_name).'%'); 
          }); 
        })
        ->when($document_date, function ($query) use ($document_date) {
          return $query->whereBetween('document_date',[Carbon::parse($document_date)->startOfMonth()->format('Y-m-d H:i:s'), Carbon::parse($document_date)->endOfMonth()->format('Y-m-d H:i:s')]);
        })
        ->when(!empty(trim($request->branch_id)), function ($query) use ($request) {
          return $query->where('branch_id', trim($request->branch_id)); 
        })
        ->whereBetween('created_at', [$date_start->startOfDay()->format('Y-m-d H:i:s'), $date_end->endOfDay()->format('Y-m-d H:i:s')])
        ->orderBy('created_at', 'desc')
        ->get();

      return response()->str_success($batches, 'success');
    }
  }

  public function show($id)
  {
    $batch = Batch::with('attachments','transactions:id,batch_id,reference_number,reference_date')->find($id);
    return response()->str_success($batch, 'success');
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


