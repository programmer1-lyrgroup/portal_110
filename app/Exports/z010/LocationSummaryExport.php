<?php

namespace App\Exports\z010;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

use App\Models\z010_DocumentArchive\Location;

class LocationSummaryExport implements FromView
{
  /**
  * @return \Illuminate\Support\Collection
  */
  public function view(): View
  {
    $locations = Location::with([
        'batches:id,branch_id,document_date',
        'batches.attachments:id,description',
        'batches.transactions:id,batch_id,reference_number',
        'batches.branch:id,company_id,name,new_bchdept_code',
        'batches.branch.company:id,name'
      ])->select('id','name')->get();

    return view('exports.excel.z010.location_summary', compact('locations'));
  }
}
