<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Exports\z010\TransactionSummaryExport;

use App\Models\BusinessUnit\Branch;
use App\Models\Employee;

use App\Models\z010_DocumentArchive\Transaction;
use App\Models\z010_DocumentArchive\Location;
use App\Models\z010_DocumentArchive\Batch;

use Carbon\Carbon;
use Storage;
use Excel;
use Auth;
use PDF;

class TransactionController extends Controller
{
  public function index(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Transaction.transactions', array('ObjectSuffix'=> HTMLObjectSuffix::get_HTMLObjectSuffix()));  
    else{
      // set Filter
      $date_start = (!empty(trim($request->date_start))) ? Carbon::parse($request->date_start) : Carbon::now();
      $date_end = (!empty(trim($request->date_end))) ? Carbon::parse(trim($request->date_end)) : Carbon::now();
      
      // get data
      $transactions = Transaction::select('id','reference_number','reference_date','remarks','received_by','submitted_by')
          ->when(!empty(trim($request->reference_number)), function ($query) use ($request) { return $query->where('reference_number' ,'like', '%'.trim($request->reference_number).'%'); })
          ->whereBetween('reference_date', [$date_start->startOfDay()->format('Y-m-d H:i:s'), $date_end->endOfDay()->format('Y-m-d H:i:s')])
          ->orderBy('created_at', 'desc')
          ->get();

      return response()->str_success($transactions, 'success');
    }
  }

  public function show(Request $request, $id)
  {
    if($request->init_page) return;  
    else {
      $transaction = Transaction::select('id','batch_id','reference_number','reference_date','remarks','received_by','submitted_by','type','location')
          ->with([
            'batch:id,branch_id,name,document_type,document_date',
            'batch.branch:id,company_id,name,new_bchdept_code',
            'batch.branch.company:id,business_unit_id,name',
            'batch.branch.company.business_unit:id,bu_code_alpha',
            'batch.attachments:id,description'
          ])->find($id);
          
      return response()->str_success($transaction , 'success');
    }
  }

  public function store(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Transaction.transaction_create', array('ObjectSuffix'=> HTMLObjectSuffix::get_HTMLObjectSuffix()));  
    else{
      try {
        $current_user = Employee::find(Auth::user()->EMPID);
        $location = Location::find($request->document_location_id);
        $branch = Branch::where('new_bchdept_code',$request->document_branch_code)->first();
        $transaction_type = strtoupper($request->transaction_type);

        // Creating TRANSACTION
        $transaction = Transaction::create(
          array(
            'reference_number' => $request->transaction_number,
            'reference_date' => Carbon::parse($request->transaction_date)->format('Y-m-d'),
            'type' => "INCOMING",
            'location' => $location->name,
            'submitted_by' => $request->transaction_submitted_by,
            'received_by' => $current_user->FIRSTNAME.' '.$current_user->LASTNAME,
            'remarks' => $request->transaction_remarks,
            'code' => Str::uuid()->toString()
          )
        );

        // Creating DOCUMENT
        $batch = Batch::create(
          array(
            'name' => ucwords($request->document_name),
            'document_type' => ucwords($request->document_type),
            'document_date' => Carbon::parse($request->document_date)->format('Y-m-d'),
            'status' => (in_array($transaction_type, ["IN","OUT"])) ? $transaction_type : "ERR",
            'code' => Str::uuid()->toString()
          )
        );

        // attaching relationship
        $batch->locations()->attach($location);
        $batch->attachments()->attach($request->document_attachment_ids);
        $batch->branch()->associate($branch);
        $batch->save();

        $transaction->created_by()->associate($current_user);
        $transaction->updated_by()->associate($current_user);
        $transaction->batch()->associate($batch);
        $transaction->save();

        return response()->str_success($transaction, 'success');
      } catch (QueryException $e) { return response()->error([$e->getMessage()]); }
    }
  }

  public function export_excel_transaction_summary()
  {
    return Excel::download(new TransactionSummaryExport, 'transaction_summary.xlsx');
  }

  public function receipt($id)
  {
    $data = [
      'data' => Transaction::with([
          'batch',
          'batch.branch:id,new_bchdept_code,name,company_id',
          'batch.branch.company',
          'batch.branch.company.business_unit',
          'batch.attachments',
        ])->find($id)
    ];

    $pdf = PDF::loadView(
      'exports.pdf.z010.transaction_receipt',
      $data, [], [
        'margin_left'          => 10,
        'margin_right'         => 10,
        'margin_top'           => 0,
        'margin_bottom'        => 10,
        'margin_header'        => 0,
        'margin_footer'        => 35,
        'title'                => 'Title',
        'author'               => 'LGC Portal',
        'format'               => 'Legal',
        'orientation'          => 'P',
        'watermark'            => '@lyr.com.ph. All Rights Reserved.',
        'show_watermark'       => true
      ]
    );

    $pdf->SetProtection(['print'], '', 'MyPassword');
    $NEW_FILE_NAME = uniqid() . 'empPDF' . Auth::user()->EMPID . '.pdf';
    $dest = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/pdf/' . $NEW_FILE_NAME;
    $pdf->save($dest);

    return response()->str_success($NEW_FILE_NAME);
  }
}