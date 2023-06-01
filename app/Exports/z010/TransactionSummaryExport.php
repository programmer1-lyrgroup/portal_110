<?php

namespace App\Exports\z010;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

use App\Models\z010_DocumentArchive\Transaction;

class TransactionSummaryExport implements FromView
{
  /**
  * @return \Illuminate\Support\Collection
  */
  public function view(): View
  {
    $transactions = Transaction::select('id','batch_id','reference_number','reference_date','remarks','received_by','submitted_by','created_at')
          ->with(['batch' => function ($query) { return $query->select('id','branch_id','document_date')->withCount('attachments')->with('branch:id,name,new_bchdept_code')->get(); } ])
          ->orderBy('created_at', 'desc')
          ->get();

    return view('exports.excel.z010.transaction_summary', compact('transactions'));
  }
}
