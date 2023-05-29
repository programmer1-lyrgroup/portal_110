<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\External\HTMLObjectSuffix;

use App\Models\BusinessUnit\Branch;
use App\Models\Employee;

use App\Models\z010_DocumentArchive\Transaction;
use App\Models\z010_DocumentArchive\Location;
use App\Models\z010_DocumentArchive\Batch;

use Carbon\Carbon;
use Storage;
use Auth;
use PDF;

class TransactionController extends Controller
{
  public function index(Request $request)
  {
    if($request->init_page) return view('system.z010_Document_Archive.Transaction.transactions', array('ObjectSuffix'=> HTMLObjectSuffix::get_HTMLObjectSuffix()));  
    else{
      // set Filter
      $rr_number = (isset($request->rr_number->onther)) ? $request->rr_number : '';
      $type = (isset($request->type)) ? $request->type : '';
      $received_by = (isset($request->received_by)) ? $request->received_by : '';
      $submitted_by = (isset($request->submitted_by)) ? $request->submitted_by : '';
      $date_from = (isset($request->date_from)) ? Carbon::parse($request->date_from)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
      $date_to = (isset($request->date_to)) ? Carbon::parse($request->date_to)->endOfDay() : Carbon::now()->endOfMonth()->endOfDay();
      // get data
      $transactions = Transaction::take(100)->get();
      // $transactions = TransactionModel::withCount(['groups'])
      //     ->with([
      //       'groups:group_id,location_id,document_type_libcode,branch_code,month_year,status',
      //       'groups.comment:id,group_id,description',
      //       'groups.branch:new_bchdept_code,name,business_unit,bu_code_alpha,company',
      //       'groups.document_type:LibCode,Description',
      //       'groups.location:id,name',
      //     ])
      //     // ->where('reference_number','like','%'.trim($rr_number).'%')
      //     // ->where('type','like','%'.trim($type).'%')
      //     // ->where('received_by','like','%'.trim($received_by).'%')
      //     // ->where('submitted_by','like','%'.trim($submitted_by).'%')
      //     // ->whereBetween('datecreated',[trim($date_from), trim($date_to)])
      //     ->orderBy('datecreated', 'DESC')
      //     ->take(400)
      //     ->get();

      return response()->str_success($transactions, 'success');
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
            'type' => ($transaction_type == "IN") ? "INCOMING" : ($transaction_type == "OUT") ? "OUTGOING": "ERROR",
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
            'status' => (in_array($transaction_type, ["IN","OUT"])) ? $transaction_type : "ERR",
            'document_date' => Carbon::parse($request->document_date)->format('Y-m-d'),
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