<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Audit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;

use App\Models\BusinessUnit\Branch;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;

use App\Models\DocumentArchive\Audit\DocumentModel;
use App\Models\DocumentArchive\Audit\GroupModel;
use App\Models\DocumentArchive\Audit\GroupCommentModel;
use App\Models\DocumentArchive\Audit\LibraryModel;
use App\Models\DocumentArchive\Audit\TransactionModel;
use App\Models\DocumentArchive\Location;

use Carbon\Carbon;
use Auth;
use PDF;
use Storage;

class TransactionController extends Controller
{
  private $ObjectSuffix = '';

  private $Transaction_View = '0';
  private $Transaction_New = '0';
  private $Transaction_Update = '0';
  private $Transaction_Remove = '0';
  private $Transaction_PrintInPDF = '0';
  private $Transaction_ExportToExcel = '0';

  public function set_user_role()
  {
    $this->ObjectSuffix = HTMLObjectSuffix::get_HTMLObjectSuffix();
    $lvEMPID = Auth::user()->EMPID;
    $qry = "Select
        portal.fn_genapp_has_access('$lvEMPID', '10010300A') as Transaction_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10010300B') as Transaction_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10010300C') as Transaction_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10010300D') as Transaction_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10010300E') as Transaction_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10010300F') as Transaction_ExportToExcel
      ";
    $rsEmpRole = CustomerModel::exec_qry($qry);
    foreach($rsEmpRole as $row){
      $this->Transaction_View =  $row->Transaction_View;
      $this->Transaction_New = $row->Transaction_New;
      $this->Transaction_Update = $row->Transaction_Update;
      $this->Transaction_Remove = $row->Transaction_Remove;
      $this->Transaction_PrintInPDF = $row->Transaction_PrintInPDF;
      $this->Transaction_ExportToExcel = $row->Transaction_ExportToExcel;
      break;
    }
  }

  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        return view('in_house.DocumentArchive.Audit.Transaction.transactions',
          array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Transaction_New'=>$this->Transaction_New
            ,'Transaction_Update'=>$this->Transaction_Update
          )
        );  
      }else{
        // set Filter
        $rr_number = (isset($request->rr_number)) ? $request->rr_number : '';
        $type = (isset($request->type)) ? $request->type : '';
        $received_by = (isset($request->received_by)) ? $request->received_by : '';
        $submitted_by = (isset($request->submitted_by)) ? $request->submitted_by : '';
        $date_from = (isset($request->date_from)) ? Carbon::parse($request->date_from)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $date_to = (isset($request->date_to)) ? Carbon::parse($request->date_to)->endOfDay() : Carbon::now()->endOfMonth()->endOfDay();
        // get data
        $transactions = TransactionModel::withCount(['groups'])
            ->with([
              'groups:group_id,location_id,document_type_libcode,branch_code,month_year,status',
              'groups.comment:id,group_id,description',
              'groups.branch:new_bchdept_code,name,business_unit,bu_code_alpha,company',
              'groups.document_type:LibCode,Description',
              'groups.location:id,name',
            ])
            // ->where('reference_number','like','%'.trim($rr_number).'%')
            // ->where('type','like','%'.trim($type).'%')
            // ->where('received_by','like','%'.trim($received_by).'%')
            // ->where('submitted_by','like','%'.trim($submitted_by).'%')
            // ->whereBetween('datecreated',[trim($date_from), trim($date_to)])
            ->orderBy('datecreated', 'DESC')
            ->take(400)
            ->get();

        return response()->success($transactions, 'success');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function store(Request $request, $type)
  {
    if($request->isMethod('post')){
      if($request->init_page == true){
        // Call the Sub routine set role
        $this->set_user_role();

        $transaction_type = ($type == 'tt000') ? "error" : $type;
        $ObjectSuffix = $this->ObjectSuffix;
        $Transaction_New = $this->Transaction_New;

        if ($type == 'tt001') return view('in_house.DocumentArchive.Audit.Transaction.Form.incoming_form', compact('ObjectSuffix','Transaction_New','transaction_type'));
        else if ($type == 'tt002') return view('in_house.DocumentArchive.Audit.Transaction.Form.return_form', compact('ObjectSuffix','Transaction_New','transaction_type'));
        else if ($type == 'tt003') return view('in_house.DocumentArchive.Audit.Transaction.Form.borrowing_form', compact('ObjectSuffix','Transaction_New','transaction_type'));
        else if ($type == 'tt004') return view('in_house.DocumentArchive.Audit.Transaction.Form.outgoing_form', compact('ObjectSuffix','Transaction_New','transaction_type'));
        else return view('in_house.DocumentArchive.Audit.Transaction.transactions', compact('ObjectSuffix','Transaction_New'));
      }else{
        try {
          $current_user = EmployeeModel::find(Auth::user()->EMPID);
          $location = Location::find($request->location);
          $branch = Branch::where('new_bchdept_code',$request->branch_code)->first();

          $trasaction_info = array(
              'reference_number' => $request->rr_number,
              'reference_date' => Carbon::parse($request->rr_date)->format('Y-m-d'),
              'code' => Str::uuid()->toString(),
              'received_by' => $current_user->FIRSTNAME.' '.$current_user->LASTNAME,
              'submitted_by' => $request->submitted_by,
              'document_date' => Carbon::parse($request->month_year)->format('Y-m-d'),
              'location' => $location->name,
              'store_code' => $branch->new_bchdept_code,
              'remarks' => $request->remarks
            );

          if ($type == 'tt001') { // TRANSACTION (Incoming)
            // Creating TRANSACTION (Incoming)
            $transaction = TransactionModel::create(array_merge($trasaction_info, ['type' => 'INCOMING']));

            // Creating GROUP
            $document_types = $request->document_types;
            foreach ($document_types as $document_type) {
              $doc_type = LibraryModel::find($document_type['code']);
              $group = GroupModel::create([
                "name" => null,
                "month_year" => Carbon::parse($request->month_year)->format('Y-m-d'),
                'status' => "IN"
              ]);

              if (isset($document_type['comment'])) $group->comment()->create(array('description' => $document_type['comment']));

              $group->location()->associate($location);
              $group->transactions()->attach($transaction);
              $group->document_type()->associate($doc_type);
              $group->branch()->associate($branch);
              $group->creator()->associate($current_user);
              $group->responsible()->associate($current_user);
              $group->save();
            }
          } else if ($type == 'tt002') { // TRANSACTION (Return)
            // Creating TRANSACTION (Return)
            $transaction = TransactionModel::create(array_merge($trasaction_info, ['type' => 'RETURN']));
            $transaction->groups()->sync($request->group_ids);

            // update document status
            GroupModel::whereIn('group_id', $request->group_ids)->update(['status' => "IN"]);
          } else if ($type == 'tt003') { // TRANSACTION (Borrow)
            // Creating TRANSACTION (Borrow)
            $transaction = TransactionModel::create(array_merge($trasaction_info, ['type' => 'BORROW']));
            $transaction->groups()->sync($request->group_ids);

            // update document status
            GroupModel::whereIn('group_id', $request->group_ids)->update(['status' => "UNRETURNED"]);
          } else if ($type == 'tt004') { // TRANSACTION (Outgoing)
            // Creating TRANSACTION (Outgoing)
            $transaction = TransactionModel::create(array_merge($trasaction_info, ['type' => 'OUTGOING']));
            $transaction->groups()->sync($request->group_ids);

            // update document status
            GroupModel::whereIn('group_id', $request->group_ids)->update(['status' => "OUT"]);
          } else {
            return view('in_house.DocumentArchive.Audit.Transaction.transactions', compact('ObjectSuffix','Transaction_New'));
          }

          $transaction->creator()->associate($current_user);
          $transaction->responsible()->associate($current_user);
          $transaction->save();

          return response()->success($transaction);
        } catch (QueryException $e) {
          return response()->error([$e->getMessage()]);
        }
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function show(Request $request)
  {
    return response()->success($transaction = TransactionModel::find($request->transaction_id)->with(['group']));
  }

  public function insert_document(Request $request, $transaction_id)
  {
    $current_user = EmployeeModel::find(Auth::user()->EMPID);
    $transaction = TransactionModel::find($transaction_id);
    $branch = Branch::where('new_bchdept_code',$request->branch_code)->get();
    
    // Creating GROUP
    $document_types = $request->document_types;
    foreach ($document_types as $document_type) {
      $doc_type = LibraryModel::find($document_type['code']);
      $group = GroupModel::create([
        "name" => null,
        "month_year" => Carbon::parse($request->month_year)->format('Y-m-d'),
        "location" => $request->location,
        'status' => "IN"
      ]);

      if (isset($document_type['comment'])) $group->comment()->create(array('description' => $document_type['comment']));

      $group->transactions()->attach($transaction);
      $group->document_type()->associate($doc_type);
      $group->branch()->associate($branch);
      $group->creator()->associate($current_user);
      $group->responsible()->associate($current_user);
      $group->save();
    }

    return response()->success($transaction);
  }

  public function day_end_report()
  {
    $data = [
      'data' => TransactionModel::with([
            'groups:group_id,branch_code,month_year'
          ])
          ->select([
            'transaction_id',
            'reference_number',
            'reference_date',
            'type',
            'received_by',
            'submitted_by'
          ])
          // ->whereBetween('datecreated',[trim($date_from), trim($date_to)])
          ->get()
    ];

    $pdf = PDF::loadView(
      'exports.pdf.inhouse.audit_document_archive_day_end_summary',
      $data, [],
      [
        'margin_left'          => 10,
        'margin_right'         => 10,
        'margin_top'           => 10,
        'margin_bottom'        => 10,
        'margin_header'        => 0,
        'margin_footer'        => 5,
        'title'                => 'List of Employee',
        'author'               => 'LGC Portal',
        'format'               => 'Letter',
        'orientation'          => 'P',
        'watermark'            => '@lyr.com.ph. All Rights Reserved.',
        'show_watermark'       => true
      ]
    );

    $pdf->SetProtection(['print'], '', 'MyPassword');
    $NEW_FILE_NAME  =  uniqid() . 'empPDF' . Auth::user()->EMPID . '.pdf';
    $dest = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/pdf/' . $NEW_FILE_NAME;
    $pdf->save($dest);

    return response()->success($NEW_FILE_NAME);
  }

  public function receipt(Request $request)
  {
    $data = [
      'data' => TransactionModel::with([
              'groups:group_id,location_id,document_type_libcode,branch_code,month_year,status',
              'groups.comment:id,group_id,description',
              'groups.branch:bu_code_alpha,business_unit,company,co_code,name,new_bchdept_code',
              'groups.document_type:LibCode,Description',
              'groups.location:id,name',
            ])->find($request->transaction_id)
    ];

    $pdf = PDF::loadView(
      'exports.pdf.inhouse.audit_document_archive_transaction_receipt',
      $data,
      [],
      [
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

    return response()->success($NEW_FILE_NAME);
  }
}
