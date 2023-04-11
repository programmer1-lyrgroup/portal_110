<?php

namespace App\Http\Controllers\InHouse\FileArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\z011\FilesExport;

use App\Models\BusinessUnit\Branch;
use App\Models\FileArchive\{
  Category,
  Location,
  File
};

use Auth;
use Excel;
use PDF;
use Storage;

class FileController extends Controller
{
  public function update_category(Request $request, $category_id, $file_id)
  {
    $file = File::find($file_id)->category()->associate(Category::where('cat_item_code', $category_id)->first());
    $file->save();

    return response()->str_success($file);
  }

  public function transfer_location(Request $request)
  {
    $file = File::find($request->file_id);
    $file->location()->associate(Location::find($request->location_id));
    $file->save();

    return response()->success($file);
  }

  public function export_excel()
  {
    return Excel::download(new FilesExport, 'file_archive.xlsx');
  }

  public function receipt(Request $request)
  {
    $data = [
      'data' => File::select([
          'control_no',
          'archive_no',
          'subject',
          'ref_no',
          'ref_doc',
          'memo_date',
          'date_effectivity',
          'file_visibility',
          'date_expiration',
          'submitted_by',
          'remarks',
          'category_id',
          'location_id',
          'branch_code'
        ])
        ->with([
          'z005_branch:new_bchdept_code,name,company_id',
          'z005_branch.company.business_unit:id,new_business_unit_alpha',
          'category:cat_item_code,cat_item_name',
          'location:id,name'
        ])->find($request->id)
    ];

    $pdf = PDF::loadView(
      'exports.pdf.z011.transaction_incoming_receipt', $data, [],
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
}
