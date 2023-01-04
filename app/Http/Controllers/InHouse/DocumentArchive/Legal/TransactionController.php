<?php

namespace App\Http\Controllers\InHouse\DocumentArchive\Legal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;

use App\External\HTMLObjectSuffix;
use App\Models\Application\File\CustomerModel;
use Auth;

use App\Models\DocumentArchive\Legal\External\EmployeeModel;

use App\Models\DocumentArchive\Legal\DocumentModel;
use App\Models\DocumentArchive\Legal\GroupModel;
use App\Models\DocumentArchive\Legal\GroupBuyerModel;
use App\Models\DocumentArchive\Legal\TransactionModel;

use Carbon\Carbon;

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
        portal.fn_genapp_has_access('$lvEMPID', '10020301A') as Transaction_View
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301B') as Transaction_New
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301C') as Transaction_Update
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301D') as Transaction_Remove
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301E') as Transaction_PrintInPDF
        ,portal.fn_genapp_has_access('$lvEMPID', '10020301F') as Transaction_ExportToExcel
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

        return view('in_house.DocumentArchive.Legal.Transaction.transactions'
          ,array(
            'ObjectSuffix'=>$this->ObjectSuffix
            ,'Transaction_New'=>$this->Transaction_New
            ,'Transaction_Update'=>$this->Transaction_Update
          )
        );
      }else{
        $transactions = TransactionModel::with('groups:group_id,name,seller')
              ->when(!empty(trim($request->type)), function ($query) use ($request){
                $query->where('type', $request->type);
              })
              ->when(!empty(trim($request->confirmed_by)), function ($query) use ($request){
                $query->where('received_by','like','%'.$request->confirmed_by.'%');
              })
              ->when(!empty(trim($request->rr_date_from) && !empty(trim($request->rr_date_to))), function ($query) use ($request){
                $query->whereBetween('reference_date',[Carbon::parse($request->rr_date_from)->startOfDay(), Carbon::parse($request->rr_date_to)->startOfDay()]);
              })
              ->when(!empty(trim($request->created_from) && !empty(trim($request->created_to))), function ($query) use ($request){
                $query->whereBetween('datecreated',[Carbon::parse(trim($request->created_from))->startOfDay(), Carbon::parse(trim($request->created_to))->startOfDay()]);
              })
              ->get();

        return response()->success($transactions, 'Incoming Document Created Successful! You can do what you want! Transaction Store JSon');
      }
    } else {
      return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
    }
  }

  public function store(Request $request, $type = 'tt000') // tt000:error tt001:incoming tt002:return tt003:borrow tt004:insert 
  {
    if ($request->isMethod('post')) {
      if ($request->get('init_page')) {
        // Call the Sub routine set role
        $this->set_user_role();

        $transaction_type = ($type == 'tt000') ? "error" : $type;
        $ObjectSuffix = $this->ObjectSuffix;
        $Transaction_New = $this->Transaction_New;

        $form_page = (($type=='tt001')?'Form.incoming_form':(($type=='tt002')?'Form.return_form':(($type=='tt003')?'Form.borrow_form':(($type=='tt001b')?'Form.incoming_form2':'transactions'))));

        return view('in_house.DocumentArchive.Legal.Transaction.'.$form_page, compact('ObjectSuffix','Transaction_New','transaction_type'));
      }else {
        $current_user = EmployeeModel::find(Auth::user()->EMPID);
        $trasaction_info = array(
          'reference_number' => $request->rr_number,
          'reference_date' => Carbon::parse($request->rr_date),
          'code' => Str::uuid()->toString(),
          'received_by' => $current_user->FIRSTNAME.' '.$current_user->LASTNAME,
          'submitted_by' => $request->submitted_by,
          'remarks' => $request->remarks
        );

        if ($type == 'tt001') { //incoming
          $transaction = TransactionModel::create(array_merge($trasaction_info, ['type' => 'INCOMING']));

          foreach ($request->attached_folders as $folder) {
            $group = GroupModel::create(array_merge(
                array(
                  'name' => $folder['name'],
                  'seller' => $folder['seller'],
                  'location' => $folder['location_of_property'],
                  'actual_paid' => Carbon::parse($folder['actual_date_paid'])->format('Y-m-d'),
                ), ['status' => 'IN']
              )
            );

            if (count($folder['documents']) > 0) {
              foreach ($folder['documents'] as $document) {
                $group->documents()->save(
                  DocumentModel::create(
                    array(
                      'documents_prepared' => $document['documents_prepared'],
                      'bir' => $document['bir'],
                      'actual' => $document['actual'],
                      'copies' => $document['copies'],
                      'remarks' => $document['remarks']
                    )
                  )
                );
              }
            }

            foreach ($folder['buyers'] as $buyer) $group->buyers()->save(GroupBuyerModel::create(array('name' => $buyer['name'])));
              
            $group->creator()->associate($current_user);
            $group->responsible()->associate($current_user);
            $group->transactions()->attach($transaction);
          }
          
          // $attached_folders = json_decode($request->attached_folders);
          
          return response()->success($transaction);
        } else if ($type == 'tt002') { //return

          return response()->success($request->all(), 'Return Document Created Successful! You can do what you want! Transaction Store JSon');
        } else if ($type == 'tt003') { //borrow

          return response()->success($request->all(), 'Borrow Document Created Successful! You can do what you want! Transaction Store JSon');
        } else {
          return response()->success($request->all(), 'Error Default/Else Document Created Successful! You can do what you want! Transaction Store JSon');
        }
      }
    } else {
      return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
    }
  }

  public function update($value='')
  {
    // code...
  }
}
