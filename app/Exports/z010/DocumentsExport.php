<?php

namespace App\Exports\z010;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

use App\Models\z010_DocumentArchive\Batch;

class DocumentsExport implements FromView
{
  /**
  * @return \Illuminate\Support\Collection
  */
  public function view(): View
  {
    $documents = Batch::getReportDocumentSummary();

    return view('exports.excel.z010.document_summary', compact('documents'));
  }
}
