<?php

namespace App\Http\Controllers\InHouse\DocumentArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Database\QueryException;

use App\External\HTMLObjectSuffix;

use App\Models\DocumentArchive\Audit\External\EmployeeModel;
use App\Models\DocumentArchive\LocationLog;
use App\Models\DocumentArchive\Location;

use Auth;

class LocationController extends Controller
{
  public function index(Request $request)
  {
    if($request->isMethod('post')){
      if ($request->init_page == true) return view('system.z010_Document_Archive.Location.locations', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      else return response()->success(Location::withCount('documents')->orderBy('created_at', 'DESC')->get(), 'success');
    } else {
      return response()->error('Bad Access!');
    }
  }

  public function store(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page) return null;
      else{
        try {
          $location = Location::create(array('name' => $request->name, 'active' => 1));

          $location_log = LocationLog::create(array('action' => 'created', 'responsible' => Auth::user()->EMPID));
          $location_log->location()->associate($location);
          $location_log->save();

          return response()->success($location);

        } catch (QueryException $e) {
          return response()->error([$e->getMessage()]);
        }
      }
    } else {
      return response()->error('Bad Access!');
    }
  }
}
