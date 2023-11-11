<?php

namespace App\Http\Controllers\InHouse\z010_DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Database\QueryException;

use App\External\HTMLObjectSuffix;

use App\Exports\z010\LocationSummaryExport;

use App\Models\z010_DocumentArchive\LocationLog;
use App\Models\z010_DocumentArchive\Location;

use Excel;
use Auth;

class LocationController extends Controller
{
  public function index(Request $request)
  {
    if ($request->init_page) return view('system.z010_Document_Archive.Location.locations', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
    else return response()->str_success(Location::withCount('batches')->orderBy('created_at', 'desc')->get(), 'success');
  }

  public function store(Request $request)
  {
    if($request->init_page) return null;
    else{
      try {
        $location = Location::create(array('name' => $request->name, 'active' => 1));

        $location_log = LocationLog::create(array('action' => 'created', 'created_by_id' => Auth::user()->EMPID));
        $location_log->location()->associate($location);
        $location_log->save();

        return response()->str_success($location);
      } catch (QueryException $e) {
        return response()->error([$e->getMessage()]);
      }
    }
  }

  public function export_excel_location_summary()
  {
    return Excel::download(new LocationSummaryExport, 'location_summary.xlsx');
  }
}
