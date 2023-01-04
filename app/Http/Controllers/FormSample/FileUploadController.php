<?php
namespace App\Http\Controllers\FormSample;

use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller as Controller;

use Auth;
class FileUploadController extends Controller
{

  /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
	
	public function index(Request $request)
    {
		if($request->isMethod('post')){
			$init_page = $request->get('init_page');
			if($init_page=="true"){
				return view(
					'FormSample.FIleUpload'
					,array()
				);
				 
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function index()
	
	public function FormUploader(Request $request)
    {
		if($request->isMethod('post')){
			$init_page = $request->get('init_page');
			if($init_page=="true"){
				return view(
					'FormSample.FIleUploadEntry'
					,array()
				);
				 
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function FormUploader()
	

} // (End Of) => class FileUploadController extends Controller