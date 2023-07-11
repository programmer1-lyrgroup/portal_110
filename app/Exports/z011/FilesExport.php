<?php

namespace App\Exports\z011;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\FileArchive\File;

class FilesExport implements FromView
{
  public function view(): View
  {
    $files = File::select(["control_no","ref_no","remarks","created_at","branch_code","category_id","subject"])
        ->with([
          'z005_branch:new_bchdept_code,name,company_id',
          'z005_branch.company.business_unit:id,new_business_unit_alpha',
          'category:cat_item_code,cat_item_name'
        ])
        ->get();
    return view('exports.excel.z011.files', compact('files'));
  }
}
