<?php namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin\UserManagementModel as UserManagementModel;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use Auth;
Use Storage;
use App\External\GraphQLApiURL as GraphQLApiURL;

class HomeController extends Controller
{
  private $Mod_App = 'portal';
  /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
	
	public function ajax_404()
    {
        return view('errors.ajax.404');
    }
	
	public function sample_menu_array(){
		$menu_items =  array();
		$Dashboard = array(
		        'title' => 'Dashboard',
		        'root' => true,
		        'icon' => 'media/svg/icons/Design/Layers.svg',
		        'page' => '/dashboard',
		      );
			  
		array_push($menu_items,$Dashboard);
		
		$Administration = 	array (
			'title' => 'Administration',
			'icon' => 'media/svg/icons/Layout/Layout-4-blocks.svg',
			'root' => true,
			'submenu' => 
			array (
			  array (
				'title' => 'Role Management',
				'page' => 'administration/role',
				'icon' => 'media/svg/icons/General/Settings-2.svg',
			  ),
			  array (
				'title' => 'User Management',
				'page' => 'administration/user',
				'icon' => 'media/svg/icons/Communication/Group.svg',
			  ),
			  array (
				'title' => 'Employee Management',
				'page' => 'administration/employee',
				'icon' => 'media/svg/icons/Layout/Layout-grid.svg',
			  ),
			),
		);
		array_push($menu_items,$Administration);
		
		$application = array (
			'title' => 'Applications',
			'icon' => 'media/svg/icons/Layout/Layout-4-blocks.svg',
			'root' => true,
			'submenu' => 
			array (
			  array (
				'title' => 'Users',
				'submenu' => 
				array (
				  array (
					'title' => 'List - Default',
					'page' => 'test',
				  ),
				),
			  ),
			  array (
				'title' => 'Profile',
				'submenu' => 
				array (
				  array (
					'title' => 'Profile 1',
					'submenu' => 
					array (
					  array (
						'title' => 'Overview 1',
						'page' => 'custom/apps/profile/profile-1/overview',
					  ),
					  array (
						'title' => 'Overview 2',
						'page' => 'custom/apps/profile/profile-1/overview',
					  ),
					  array (
						'title' => 'Level 5',
						'submenu' => 
						array (
						  array (
							'title' => 'Level 5 - Stage 1',
							'page' => 'custom/apps/profile/profile-1/overview',
						  ),
						  array (
							'title' => 'Level 5 - Stage 2',
							'page' => 'custom/apps/profile/profile-1/overview',
						  ),
						),
					  ),
					),
				  ),
				  array (
					'title' => 'Profile 2',
					'page' => 'custom/apps/profile/profile-2',
				  ),
				  array (
					'title' => 'Profile 3',
					'page' => 'custom/apps/profile/profile-3',
				  ),
				  array (
					'title' => 'Profile 4',
					'page' => 'custom/apps/profile/profile-4',
				  ),
				),
			  ),
			),
		);
		array_push($menu_items,$application);
		
		return $menu_items;
	} // (End Of) => public function sample_menu_array()
	
	public function keep_alive(Request $request)
	{
		$rsNotifiable = [];
		$has_pending  = 0;
		$loop_count = 0;
		try {
			while($loop_count <= 10) {
				$rsNotifiable = UserManagementModel::sp_notifiable_counter($this->Mod_App, Auth::user()->id);
				foreach($rsNotifiable as $row){
					$has_pending = $row->has_pending;
					break; // Exit => foreach($rsNotifiable as $row)
				}

				if($has_pending != 0){
					break; // Exit => while($loop_count <= 1000)
				}
				
				$loop_count = $loop_count + 1;
				
				sleep(6); // sleep for 6 seconds
			} // (End of) => while($loop_count <= 10) 
		}catch(\Exception $e){}

		return response()->json(['has_pending'=>$has_pending,'loop_count'=>$loop_count,'rs'=>$rsNotifiable]);
	} // (End Of) => public function keep_alive(Request $request)
	
	public function app_menu(){
		$menu_items =  array();
		$qry = "Call portal.sp_sidebar(". Auth::user()->EMPID .", '')";
		$rsMenu = UserManagementModel::exec_qry($qry);
		$JSON_MENU = '';
		foreach($rsMenu as $row){
			$JSON_MENU = $row->JSON_MENU;
			break;
		} // (End Of) => foreach($rsMenu as $row)
		
		$menu_items = json_decode($JSON_MENU,true);
		
		return $menu_items;
	} // (End Of) => public function app_menu()
	
	public function index()
    {
		$branch_code = "-1";
		$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/avatar.png";
		$photo_path = 'storage/avatar.png';
		$rsUser = UserManagementModel::sp_user_get($this->Mod_App, $branch_code, Auth::user()->id);
		try {
			foreach($rsUser as $row){
				if(trim($row->user_avatar)!=""){
					$photo_path = "storage/public/images/user/$row->user_id/$row->user_avatar";
					$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/images/user/$row->user_id/$row->user_avatar";
				}
				break;
			}
			
			if($PHOTO_PATH_base64 !=""){
				$type = pathinfo($PHOTO_PATH_base64, PATHINFO_EXTENSION);
				$data = file_get_contents($PHOTO_PATH_base64);
				$PHOTO_PATH_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
			}
		}
		catch(\Exception $e){
			$photo_path = $e;
			$PHOTO_PATH_base64 = "";
		}

		// Get User Menu
		$items = $this->app_menu();

		$rsLogHistory = UserManagementModel::sp_log_in_history(Auth::user()->username);
        return view(
			'pages.index'
			,array(
				'photo_path' => $photo_path
				,'PHOTO_PATH_base64' => $PHOTO_PATH_base64
				,'items'=> $items
				,'rsLogHistory'=> $rsLogHistory
				,'ObjectSuffix' => HTMLObjectSuffix::get_HTMLObjectSuffix()
				,"portal-gql-api-url" => GraphQLApiURL::get_url()
			)
		);
    } // (End Of) => public function index()
	
} // (End Of) => class HomeController extends Controller
