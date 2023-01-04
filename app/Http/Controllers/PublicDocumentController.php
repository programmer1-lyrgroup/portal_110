<?php namespace App\Http\Controllers;
use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use Auth;

class PublicDocumentController extends Controller{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
	}
	
	public function index_pdfviewer(Request $request)
	{	
		if(!$request->isMethod('post')){
			return redirect()->route('badaccess');
		}else{
			$token 		= 	$request->get('_token');
			$title		= 	$request->get('title');
			$pdffile	= 	$request->get('pdffile');
			$gql_app	= 	$request->get('gql_app');

			$module	= 	$request->get('module');
			$rec_type	= 	$request->get('rec_type');
			$ref_id	= 	$request->get('ref_id');
			if($token 	!=  csrf_token()){
				return redirect()->route('badaccess');
			}else{
				if( isset($module) ){
					$db_config_connection = "";
					if($module == Module_HO_Archive){
						$db_config_connection = DB_Connection_HO_Archive;
					}
					
					if($db_config_connection !=""){
						$rsTmp =  DB::connection(DB_Connection_HO_Archive)->select(
							'Call sp_status_history_create(?, ?, ?, ?, ?, ?, ?, ?, ?)' 
							,array(
								$rec_type   // pRectype       Varchar(20)
								,$ref_id    //  pRefid         Int
								,''   //  pStat          Varchar(20)
								,Auth::user()->id   //  pResponsible   Int
								,''        //  --  pRemarks       Varchar(5000)
								,Carbon::now()->toDateTimeString() // pLog_date      Date
								,'VW'  //  pAction        Varchar(20)
								,'-1'  //  pAudit_log_id  Int
								,'' 
							)
						);
					}
				}

				return view(
					'layout.pdfviewer'
					,array(
						'title'=>$title
						,'pdffile'=>$pdffile
						,'gql_app'=>$gql_app
					)
				);
			}
		}
	}
	
	public function index_imageviewer(Request $request)
	{	
		if(!$request->isMethod('post')){
			return redirect()->route('badaccess');
		}else{
			$token 		= 	$request->get('_token');
			$title		= 	$request->get('title');
			$image_file	= 	$request->get('image_file');
			$gql_app	= 	$request->get('gql_app');

			$module	= 	$request->get('module');
			$rec_type	= 	$request->get('rec_type');
			$ref_id	= 	$request->get('ref_id');
			if($token 	!=  csrf_token()){
				return redirect()->route('badaccess');
			}else{
				if( isset($module) ){
					$db_config_connection = "";
					if($module == Module_HO_Archive){
						$db_config_connection = DB_Connection_HO_Archive;
					}
          if($db_config_connection !=""){
            $rsTmp =  DB::connection(DB_Connection_HO_Archive)->select(
              'Call sp_status_history_create(?, ?, ?, ?, ?, ?, ?, ?, ?)' 
              ,array(
                $rec_type   // pRectype       Varchar(20)
                ,$ref_id    //  pRefid         Int
                ,''   //  pStat          Varchar(20)
                ,Auth::user()->id   //  pResponsible   Int
                ,''        //  --  pRemarks       Varchar(5000)
                ,Carbon::now()->toDateTimeString() // pLog_date      Date
                ,'VW'  //  pAction        Varchar(20)
                ,'-1'  //  pAudit_log_id  Int
                ,'' 
              )
            );
          }
				}

				return view(
					'layout.imageviewer'
					,array(
						'title'=>$title
						,'image_file'=>$image_file
						,'gql_app'=>$gql_app
					)
				);
			}
		}
	}
	
	public function index_imageviewer_dl(Request $request)
	{	
		if(!$request->isMethod('post')){
			return redirect()->route('badaccess');
		}else{
			$token 		= 	$request->get('_token');
			$title		= 	$request->get('title');
			$image_file	= 	$request->get('image_file');
			$gql_app	= 	$request->get('gql_app');
			if($token 	!=  csrf_token()){
				return redirect()->route('badaccess');
			}else{
				return view(
					'layout.imageviewer_dl'
					,array(
						'title'=>$title
						,'image_file'=>$image_file
						,'gql_app'=>$gql_app
					)
				);
			}
		}
	}
} // end of class ReporticoController extends Controller{