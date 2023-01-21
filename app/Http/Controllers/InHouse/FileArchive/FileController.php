<?php

namespace App\Http\Controllers\InHouse\FileArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\z011\FilesExport;

use App\Models\BusinessUnit\Branch;
use App\Models\FileArchive\File;

use Excel;

class FileController extends Controller
{
  public function export_excel()
  {
    return Excel::download(new FilesExport, 'file_archive.xlsx');
  }
}
