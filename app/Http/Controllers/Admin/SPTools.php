<?php namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\PortalModel as PortalModel;

class SPTools extends Controller{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
	}
	
	/**
	 * 
	 * Http Method = Post
	 * @return Response
	*/
    public function get_geomas_phil(Request $request)
    {
		if($request->isMethod('post')){
			$category = $request->get('category');
			$code = $request->get('code');
			$token = $request->get('_token');
			if($token != csrf_token()){
				return response()->json(['Level'=>'error','Message'=>'Bad Access','rs'=>'']);
			}else{
				$rsList = PortalModel::sp_geomas_phil_list($category,$code);
				$TOTALROWS = 0;
				foreach($rsList as $row){
					$TOTALROWS = $row->TOTALROWS;
					break;
				}
				return response()->json(['Level'=>'success','Message'=>'success','TOTALROWS'=>$TOTALROWS,'rs'=>$rsList]);
			}
			 
		}else{
			return response()->json(['Level'=>'error','Message'=>'Bad Access','rs'=>'']);
		}
    }

	/**
	 * 
	 * Http Method = Post
	 * @return Response
	*/
    public function geomas_phil_list_v2(Request $request)
    {
		if($request->isMethod('post')){
			$RegionCode 	= 	$request->get('RegionCode');
			$City 			= 	$request->get('City');
			$Barangay		= 	$request->get('Barangay');
			$token 			= 	$request->get('_token');
			if($token != csrf_token()){
				return response()->json(['Level'=>'error','Message'=>'Bad Access','rs'=>'']);
			}else{
				$rsList = PortalModel::sp_geomas_phil_list_v2($RegionCode,$City,$Barangay);
				$TOTALROWS = 0;
				foreach($rsList as $row){
					$TOTALROWS = $row->TOTALROWS;
					break;
				}
				return response()->json(['Level'=>'success','Message'=>'success','TOTALROWS'=>$TOTALROWS,'rs'=>$rsList]);
			}
			 
		}else{
			return response()->json(['Level'=>'error','Message'=>'Bad Access','rs'=>'']);
		}
    }

} // end of class SPTools extends Controller{