<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use App\External\DBName as DBName;
use App\Models\Admin\EmployeeModel as EmployeeModel;
use App\Models\Admin\PortalModel as PortalModel;
use App\Exports\Admin\EmployeeExport as EmployeeExport;
use Illuminate\Support\Str;
use File;
use Auth;
use Excel;
use PDF;
use Storage;

class EmplyeeController extends Controller
{
    private $Employee_View 		 = 	0;
    private $Employee_New  		 =	0;
    private $Employee_Update 	 = 	0;
    private $Employee_Remove 	 = 	0;
    private $Employee_PrintInPDF = 	0;
    private $Employee_ExportToExcel = 0;
    private $Record_Type 		=	'EMP'; // EMP=> EMPLOYEE
    
    private $ObjectSuffix       =  '';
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

	public function set_user_role()
	{
		$this->ObjectSuffix  =   HTMLObjectSuffix::get_HTMLObjectSuffix();
		$lvEMPID	 =  Auth::user()->EMPID;
		$qry =	"Select
					portal.fn_genapp_has_access('$lvEMPID', '010301') as Employee_View
					,portal.fn_genapp_has_access('$lvEMPID', '010302') as Employee_New
					,portal.fn_genapp_has_access('$lvEMPID', '010303') as Employee_Update
					,portal.fn_genapp_has_access('$lvEMPID', '010304') as Employee_Remove
					,portal.fn_genapp_has_access('$lvEMPID', '010305') as Employee_PrintInPDF
					,portal.fn_genapp_has_access('$lvEMPID', '010306') as Employee_ExportToExcel
				";
		$rsEmpRole = EmployeeModel::exec_qry($qry);
		foreach ($rsEmpRole as $row) {
			$this->Employee_View 		=  $row->Employee_View;
			$this->Employee_New 		=  $row->Employee_New;
			$this->Employee_Update 		=  $row->Employee_Update;
			$this->Employee_Remove		=  $row->Employee_Remove;
			$this->Employee_PrintInPDF 	=  $row->Employee_PrintInPDF;
			$this->Employee_ExportToExcel =  $row->Employee_ExportToExcel;
			break;
		}
	}
	
	public function index(Request $request)
	{
		if ($request->isMethod('post')) {
			$init_page = $request->get('init_page');
			if ($init_page == "true") {
				// Call the Sub routine set role
				$this->set_user_role();

				$max_date  =  date_format(new  \DateTime(), "m/d/Y");
				$cur_datetime  =  date_format(new \DateTime(), "Y/m/d H:i:s");

				$emp_name  	=   trim(session('Emp_emp_name', ''));
				$date_from  	=   trim(session('Emp_date_from', ''));
				if ($date_from != "") {
					$date_from    =  new \DateTime($date_from);
					$date_to      =  trim(session('Emp_date_to'));
					$date_to      =  new \DateTime($date_to);
				} else {
					$date_to   	= new \DateTime();
					$date_from 	= 	new \DateTime();
					/* Adjust the date from value, subtract 45 days */
					date_sub($date_from, date_interval_create_from_date_string("1825 days"));
				}

				return view(
					'admin.employee.index',
					array(
						'ObjectSuffix' => $this->ObjectSuffix, 'Employee_View' => $this->Employee_View, 'Employee_New' => $this->Employee_New, 'Employee_Update' => $this->Employee_Update, 'Employee_Remove' => $this->Employee_Remove, 'Employee_PrintInPDF' => $this->Employee_PrintInPDF, 'Employee_ExportToExcel' => $this->Employee_ExportToExcel, 'max_date' => $max_date, 'cur_datetime' => $cur_datetime, 'emp_name' => $emp_name, 'date_from' => date_format($date_from, "m/d/Y"), 'date_to'   => date_format($date_to, "m/d/Y")
					)
				);
			} else {
				$emp_name 	= 	$request->get('emp_name');
				$date_from 	= 	$request->get('date_from');
				$date_from 	=	date("Y-m-d", strtotime($date_from));
				$date_to 	= 	$request->get('date_to');
				$date_to 	=	date("Y-m-d", strtotime($date_to));

				session(['Emp_date_from' => $date_from]);
				session(['Emp_date_to' => $date_to]);
				session(['Emp_emp_name' => $emp_name]);

				$rsList = EmployeeModel::sp_employee_list($this->Mod_App, $date_from, $date_to, $emp_name, Auth::user()->EMPID);
				return response()->json(['Level' => 'success', 'Message' => 'success', 'rsList' => $rsList]);
			}
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function index()

	public function search_4_modal(Request $request)
	{
		if ($request->isMethod('post')) {
			$last_name 	= 	$request->get('last_name');
			$first_name 	= 	$request->get('first_name');
			$rsList = EmployeeModel::sp_employee_list_4_modal_search($this->Mod_App, $last_name, $first_name);
			return response()->json(['Level' => 'Granted', 'Message' => 'Granted', 'rs' => $rsList]);
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function search_4_modal(Request $request)

	public function download_excel(Request $request)
	{
		if ($request->isMethod('post')) {
			try {
				$return_url = '';
				$qry = "
					SELECT
					EMPID, LASTNAME, FIRSTNAME, MIDDLENAME, GENDER, MOBILENO, TELNO
					,EMAIL, RELIGION, CIVILSTATUS, BIRTHDATE, REGION, PROVINCE, CITYTOWN
					,BARANGAY, ADDRESS, DATEHIRED, EMPPOSCODE, EMPSTATUS, DEPTCODE
					,ENCODER, DATECREATED, UPDATEDBY, LASTUPDATE, PHOTO_PATH, ABOUT
					FROM portal.employees
				";
				$rsList = EmployeeModel::exec_qry($qry);
				$return_url = 'Employee.xlsx';
				Excel::store(new EmployeeExport($rsList), 'Employee.xlsx', 'excel_storage', \Maatwebsite\Excel\Excel::XLSX);
				return response()->json(['Level' => "Granted", 'Message' => "Granted", 'excel_url' => $return_url]);
			} // close for try
			catch (\Exception $e) {
				return response()->json(['Level' => "Error", 'Message' => $e->getMessage()]);
			}
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function download_excel(Request $request)

	public function download_pdf(Request $request)
	{
		$qry = "
			SELECT
			   EMPID, LASTNAME, FIRSTNAME, MIDDLENAME, GENDER, MOBILENO, TELNO
			   ,EMAIL, RELIGION, CIVILSTATUS, BIRTHDATE, REGION, PROVINCE, CITYTOWN
			   ,BARANGAY, ADDRESS, DATEHIRED, EMPPOSCODE as EMPPOSITION, EMPSTATUS, DEPTCODE
			   ,ENCODER, DATECREATED, UPDATEDBY, LASTUPDATE, PHOTO_PATH, ABOUT
			   ,1 as RESPONSIBLE
			FROM portal.employees
		";

		$rsList = EmployeeModel::exec_qry($qry);

		$data = ['rsList' => $rsList];
		$pdf = PDF::loadView(
			'exports.pdf.admin.employee',
			$data,
			[],
			[
				'margin_left'          => 10,
				'margin_right'         => 10,
				'margin_top'           => 10,
				'margin_bottom'        => 10,
				'margin_header'        => 0,
				'margin_footer'        => 5,
				'title'                => 'List of Employee',
				'author'               => 'LGC Portal',
				'format'               => 'Folio',
				'orientation'          => 'P',
				'watermark'            => '@lyr.com.ph. All Rights Reserved.',
				'show_watermark'       => true
			]
		);

		$pdf->SetProtection(['print'], '', 'MyPassword');
		$NEW_FILE_NAME	=  uniqid() . 'empPDF' . Auth::user()->EMPID . '.pdf';
		$dest =  Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/pdf/' . $NEW_FILE_NAME;
		$pdf->save($dest);
		return response()->json(['Level' => "Granted", 'Message' => 'Granted', 'pdf_url' => $NEW_FILE_NAME]);
	} // (End Of) => public function download_excel(Request $request)

	public function new_employee(Request $request)
	{
		if ($request->isMethod('post')) {
			try {
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if ($init_page == "true") {
					// Call the Sub routine set role
					$this->set_user_role();
					$form_title = ($this->Employee_New == "1" ? "Employee Entry [ New ]" : "Employee Entry");
					$write_access = ($this->Employee_New == "1" ? "1" : "0");

					$rsReligion = EmployeeModel::sp_emp_get_religion_list($this->Mod_App);
					$rsEmpPos = EmployeeModel::sp_employeesposition_list($this->Mod_App);
					$rsDeptList = EmployeeModel::sp_department_list($this->Mod_App);
					$rsRegionAll = PortalModel::sp_geomas_phil_list("region", "");
					return view(
						'admin.employee.employee_entry',
						array(
							'ObjectSuffix' => $this->ObjectSuffix, 'FORM_MODE'   => "NEW", 'write_access'	 =>  $write_access, 'Employee_View' => $this->Employee_View, 'Employee_New' => $this->Employee_New, 'Employee_Update' => $this->Employee_Update, 'Employee_Remove' => $this->Employee_Remove, 'Employee_PrintInPDF' => $this->Employee_PrintInPDF, 'Employee_ExportToExcel' => $this->Employee_ExportToExcel, 'form_title'  => $form_title, 'rsReligion'  => $rsReligion, 'rsEmpPos'    => $rsEmpPos, 'rsDeptList'  => $rsDeptList, 'rsRegionAll'  => $rsRegionAll, 'rsData' 		=> null, 'PHOTO_PATH' 	=> '', 'PHOTO_PATH_base64' => '', 'rsStatHis' => null
						)
					);
				} elseif ($FORM_MODE == "NEW") {
					$fname = $request->get('fname');
					$mname = $request->get('mname');
					$lname = $request->get('lname');

					$bday = $request->get('bday');
					$gender = $request->get('gender');
					$civil_status = $request->get('civil_status');
					$religion = $request->get('religion');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$date_hired = $request->get('date_hired');
					$position = $request->get('position');
					$employee_status = $request->get('employee_status');
					$department = $request->get('department');
					$add_region = $request->get('add_region');
					$add_province = $request->get('add_province');
					$add_city_town = $request->get('add_city_town');
					$add_barangay = $request->get('add_barangay');
					$add_street = $request->get('add_street');

					$rsTmp = EmployeeModel::sp_employee_create(
						$this->Mod_App,
						$lname,
						$fname,
						$mname,
						$gender,
						$bday,
						$civil_status,
						$religion,
						$mobile,
						$telno,
						$email,
						$add_region,
						$add_province,
						$add_city_town,
						$add_barangay,
						$add_street,
						$date_hired,
						$position,
						$employee_status,
						$department,
						Auth::user()->EMPID
					);

					$Level = "Error";
					$Message = "INVALID DATABASE RESULT!";
					$EMPID   = 0;
					foreach ($rsTmp as $row) {
						$Level = $row->Level;
						$Message = $row->Message;
						if ($Level == "Granted") {
							$EMPID   = $row->EMPID;
						}
						break;
					}
					return response()->json(['Level' => $Level, 'Message' => $Message, 'EMPID' => $EMPID]);
				} // (End Of) => elseif($FORM_MODE == "NEW")
			} // (End Of) => try body
			catch (\Exception $e) {
				return response()->json(['Level' => "Error", 'Message' => $e->getMessage(), 'rs' => null]);
			}
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function new_employee()

	public function update_employee(Request $request)
	{
		if ($request->isMethod('post')) {
			try {
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if ($init_page == "true") {
					$db_name 	= 	DBName::get_db_name($this->Mod_App);

					// Call the Sub routine set role
					$this->set_user_role();
					$form_title = ($this->Employee_Update == "1" ? "Employee Entry [ Update ]" : "Employee Entry");
					$write_access = ($this->Employee_Update == "1" ? "1" : "0");

					$EMPID = trim($request->get('token2', "0"));
					$EMPID = ($EMPID == "" ? "0" : $EMPID);
					$rsReligion = EmployeeModel::sp_emp_get_religion_list($this->Mod_App);
					$rsEmpPos = EmployeeModel::sp_employeesposition_list($this->Mod_App);
					$rsDeptList = EmployeeModel::sp_department_list($this->Mod_App);
					$rsRegionAll = PortalModel::sp_geomas_phil_list("region", "");
					$rsData = EmployeeModel::sp_employee_get($this->Mod_App, $EMPID);
					
					$PHOTO_PATH = "";
					$PHOTO_PATH_base64 = "";
					try {
						foreach($rsData as $row){
							if(trim($row->PHOTO_PATH)!=""){
								$PHOTO_PATH = "";
								$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/images/user/" . $row->link_user_id . "/$row->link_user_avatar";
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
						$PHOTO_PATH = "";
						$PHOTO_PATH_base64 = "";
					}

					$rsStatHis  =  EmployeeModel::exec_qry("Call  $db_name.sp_status_history_get('$this->Record_Type',$EMPID);");

					return view(
						'admin.employee.employee_entry',
						array(
							'ObjectSuffix'  => $this->ObjectSuffix, 'FORM_MODE'    => "UPDATE", 'write_access'	 =>  $write_access, 'Employee_View' => $this->Employee_View, 'Employee_New' => $this->Employee_New, 'Employee_Update' => $this->Employee_Update, 'Employee_Remove' => $this->Employee_Remove, 'Employee_PrintInPDF' => $this->Employee_PrintInPDF, 'Employee_ExportToExcel' => $this->Employee_ExportToExcel, 'form_title'   => $form_title, 'rsReligion'   => $rsReligion, 'rsEmpPos'     => $rsEmpPos, 'rsDeptList'   => $rsDeptList, 'rsRegionAll'  => $rsRegionAll, 'rsData' 		=> $rsData, 'PHOTO_PATH'   => $PHOTO_PATH, 'PHOTO_PATH_base64' => $PHOTO_PATH_base64, 'rsStatHis' => $rsStatHis
						)
					);
				} elseif ($FORM_MODE == "UPDATE") {
					$empid = $request->get('empid');
					$fname = $request->get('fname');
					$mname = $request->get('mname');
					$lname = $request->get('lname');

					$bday = $request->get('bday');
					$gender = $request->get('gender');
					$civil_status = $request->get('civil_status');
					$religion = $request->get('religion');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$date_hired = $request->get('date_hired');
					$position = $request->get('position');
					$employee_status = $request->get('employee_status');
					$department = $request->get('department');
					$add_region = $request->get('add_region');
					$add_province = $request->get('add_province');
					$add_city_town = $request->get('add_city_town');
					$add_barangay = $request->get('add_barangay');
					$add_street = $request->get('add_street');

					$rsTmp = EmployeeModel::sp_employee_update(
						$this->Mod_App,
						$empid,
						$lname,
						$fname,
						$mname,
						$gender,
						$bday,
						$civil_status,
						$religion,
						$mobile,
						$telno,
						$email,
						$add_region,
						$add_province,
						$add_city_town,
						$add_barangay,
						$add_street,
						$date_hired,
						$position,
						$employee_status,
						$department,
						Auth::user()->EMPID
					);

					$Level = "Error";
					$Message = "INVALID DATABASE RESULT!";
					$EMPID   = 0;
					foreach ($rsTmp as $row) {
						$Level = $row->Level;
						$Message = $row->Message;
						if ($Level == "Granted") {
							$EMPID   = $row->EMPID;
						}
						break;
					}
					return response()->json(['Level' => $Level, 'Message' => $Message, 'EMPID' => $EMPID]);
				} // (End Of) => elseif($FORM_MODE == "NEW")
			} // (End Of) => try body
			catch (\Exception $e) {
				return response()->json(['Level' => "Error", 'Message' => $e->getMessage(), 'rs' => null]);
			}
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function update_employee()

	/**
	 * Remove the directory and its content (all files and subdirectories).
	 * @param string $dir the directory name
	 */
	private function rmrf($dir)
	{
		foreach (glob($dir) as $file) {
			if (is_dir($file)) {
				$this->rmrf("$file/*");
				rmdir($file);
			} else {
				unlink($file);
			}
		}
	} // (End Of) => private function rmrf($dir)

	public function upload_photo(Request $request)
	{
		if ($request->isMethod('post')) {
			try {
				if ($request->hasFile('emp_photo')) {
					$file = $request->file('emp_photo');
					$file_name = "img_" . Str::uuid() . "." . $file->getClientOriginalExtension();
					$thumbnail_file_name = $file_name;
					$emp_id_photo = $request->get('empid');
					$rsTmp = EmployeeModel::sp_employee_update_photo_path($this->Mod_App, $emp_id_photo, $file_name, Auth::user()->EMPID);
					$Level = "Error";
					$Message = "INVALID DATABASE RESULT!";
					$target_emp_user_id = 'TMP';
					foreach ($rsTmp as $row) {
						$Level = $row->Level;
						$Message = $row->Message;

						if($Level == "Granted"){
							$target_emp_user_id = $row->user_id;
						}
						break;
					}

					// --------------------------------------------------------------------
					/** Permanent Storage **/
					// --------------------------------------------------------------------
					$target_path = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/storage/public/images/user/' . $target_emp_user_id;
					//Check if the directory already exists.
					if(!is_dir($target_path)){
						//Directory does not exist, so lets create it.
						mkdir($target_path, 0755, true);
					}

					if (file_exists("$target_path/$file_name")) {
						@unlink("$target_path/$file_name");
					}
					// Move Uploaded Picture Permanent Storage
					$file->move("$target_path/", $file_name);
					// --------------------------------------------------------------------
					/** (End Of) => Permanent Storage **/
					// --------------------------------------------------------------------
					
					
					// --------------------------------------------------------------------
					/** Thumbnail Storage **/
					// --------------------------------------------------------------------
					
					//$target_thumbnail_path = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/public/' .  config('chatify.user_avatar.folder') . '/thumbnail/employee/';
					/**
					 * @param $src - a valid file location
					 * @param $dest - a valid file target
					 * @param $targetWidth - desired output width
					 * @param $targetHeight - desired output height or null
					*/
					//if (file_exists("$target_thumbnail_path/$thumbnail_file_name")) {
					//	@unlink("$target_thumbnail_path/$thumbnail_file_name");
					//}
					//CreateThumbnail::createThumbnail("$target_path/$file_name", "$target_thumbnail_path/$thumbnail_file_name", 32, 32);
					// --------------------------------------------------------------------
					/** (End Of) => Thumbnail Storage **/
					// --------------------------------------------------------------------
					

					return response()->json(['Level' => $Level, 'Message' => $Message]);
				} else {
					return response()->json(['Level' => 'Error', 'Message' => 'File Not Found!']);
				}
			} // (End Of) => try body
			catch (\Exception $e) {
				return response()->json(['Level' => "Error", 'Message' => $e->getMessage()]);
			}
		} // (End Of) => if($request->isMethod('post'))
	} // Close for  public function upload_photo(Request $request)

	/**
	 * 
	 * Http Method = Post
	 * @return Response
	 */
	public function get_photo(Request $request)
	{
		if ($request->isMethod('post')) {
			try {
				if ($request->isMethod('post')) {
					$userid = trim($request->get('userid'));
					$filename = trim($request->get('filename'));
					$dt_uuid = $request->get('dt_uuid');

					$new_file_name = "";
					$target_path = "";

					if($filename != ""){
						$target_path = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/storage/public/images/user/' .  "/$userid/$filename";
					} // (End Of) => if($target_path != "")
					else{
						$target_path = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/storage/public/avatar.png';
					}
					
					$file_extensions  =  File::extension($target_path);
					$new_file_name   =  uniqid() . "emp$userid" . "." . $file_extensions;
					$dest_path =  Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . '/tmp/images';

					$sv_emp_photo =  trim(session("ept$userid"));
					if ($sv_emp_photo != "") {
						if (!File::exists("$dest_path/$sv_emp_photo")) {
							// Create Directory If not exists
							if (!file_exists($dest_path)) {
								mkdir($dest_path, 0755);
							}
							File::copy($target_path, "$dest_path/$new_file_name");
							session(["ept$userid" => $new_file_name]);
						} else {
							$new_file_name = $sv_emp_photo;
						}
					} else {
						// Create Directory If not exists
						if (!file_exists($dest_path)) {
							mkdir($dest_path, 0755);
						}

						File::copy($target_path, "$dest_path/$new_file_name");
						session(["ept$userid" => $new_file_name]);
					}
					
					return response()->json(['Level' => 'Granted', 'Message' => 'Granted', 'image_path' => $new_file_name, 'dt_uuid' => $dt_uuid]);
				} else {
					return response()->json(['Level' => 'Error', 'Message' => 'Bad Access', 'image_path' => '']);
				}
			} // (End Of) => try body
			catch (\Exception $e) {
				return response()->json(['Level' => "Error", 'Message' => $e->getMessage()]);
			}
		} else {
			return response()->json(['Level' => 'Error', 'Message' => 'Bad Access', 'image_path' => '']);
		}
	} // (End Of) => public function get_photo(Request $request)

} // (End Of) => class EmplyeeController extends Controller
