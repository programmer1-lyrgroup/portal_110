<?php

namespace App\Exports\z010;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\DocumentArchive\Audit\GroupModel;

class DocumentsOldExport implements FromView
{
  public function view(): View
  {
    $documents = GroupModel::select([
            'group_id',
            'location_id',
            'month_year',
            'datecreated',
            'branch_code',
            'document_type_libcode'
          ])
          ->with([
            'branch:id,company_id,bu_code_alpha,new_bchdept_code,name',
            'branch.company:id,name',
            'document_type:LibCode,Description',
            'location:id,name',
            'transactions:transaction_id,reference_number'
          ])
          ->get();
    return view('exports.excel.z010.documents', ['documents' => $documents]);
  }
}