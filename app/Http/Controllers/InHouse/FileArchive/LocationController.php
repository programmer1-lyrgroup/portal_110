<?php

namespace App\Http\Controllers\InHouse\FileArchive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Database\QueryException;

use App\External\HTMLObjectSuffix;

use App\Models\FileArchive\LocationLog;
use App\Models\FileArchive\Location;

use Auth;

class LocationController extends Controller
{
  public function index(Request $request)
  { 
    if($request->isMethod('post')){
      if ($request->init_page == true) return view('system.z011_File_Archive.Location.locations', array('ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()) );  
      else return response()->success(Location::getLocation(), 'success');
    } else return response()->error('Bad Access!');
  }

  public function store(Request $request)
  {
    if($request->isMethod('post')){
      if($request->init_page) return null;
      else{
        try {
          $user = Auth::user();

          $location = Location::create(array('name' => $request->name, 'active' => 1));
          $location->created_by()->associate($user);
          $location->updated_by()->associate($user);
          $location->save();

          $location_log = LocationLog::create(array('action' => 'created', 'responsible' => $user->id));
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
