<?php

use Illuminate\Support\Facades\Route;

use App\Models\DocumentArchive\IncomingModel;

use App\Http\Controllers\InHouse\DocumentArchive\DocumentController;
use App\Http\Controllers\InHouse\DocumentArchive\OutgoingController;
use App\Http\Controllers\InHouse\DocumentArchive\IncomingController;

use App\Http\Controllers\InHouse;

use App\Http\Controllers\InHouse\{
  DocumentArchive\Audit,
  z010_DocumentArchive,
  BusinessUnit,
  DocumentArchive,
  FileArchive,
  Manufacturing,
  SystemManagement
};

 
Route::get('/phpmyinfo', function () {
    phpinfo();
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes(
	[
	 'register' => false, // Registration Routes...
	  'reset' => false, // Password Reset Routes...
	  'verify' => false, // Email Verification Routes...
	]
);

Route::post('keep-alive', 'HomeController@keep_alive');
Route::post('/ajax/404', 'HomeController@ajax_404')->name('ajax_404');
Route::post('/reports/public documents/pdf', 'PublicDocumentController@index_pdfviewer');
Route::post('/reports/public documents/images', 'PublicDocumentController@index_imageviewer');
Route::post('/reports/public documents/images/dl', 'PublicDocumentController@index_imageviewer_dl');

Route::post('/dashboard', 'DashBoardController@dashboard');

Route::get('/', 'HomeController@index')->name('public_index');
Route::get('/home', 'HomeController@index')->name('home');

Route::post('tools/geomas_phil_list_v2', 'Admin\SPTools@geomas_phil_list_v2');


Route::post('administration/GraphQL/Query', 'Admin\TestGraphQLController@index_query');
Route::post('administration/GraphQL/Mutation', 'Admin\TestGraphQLController@index_mutation');


Route::post('/administration/role', 'Admin\RoleController@index')->name('index_role');
Route::post('/administration/role/new', 'Admin\RoleController@new_role')->name('new_role');
Route::post('/administration/role/update', 'Admin\RoleController@update_role')->name('update_role');
Route::post('/administration/role/get_users_list', 'Admin\RoleController@get_users_list')->name('get_users_list');

// Sample With Password Confirmation
//Route::post('/admin/employee', 'Admin\EmplyeeController@index')->middleware(['auth', 'password.confirm']);
Route::post('/administration/employee', 'Admin\EmplyeeController@index')->name('employee_index');
Route::post('/administration/employee/new', 'Admin\EmplyeeController@new_employee')->name('employee_new');
Route::post('/administration/employee/download/excel', 'Admin\EmplyeeController@download_excel')->name('employee_download_excel');
Route::post('/administration/employee/download/pdf', 'Admin\EmplyeeController@download_pdf')->name('employee_download_pdf');
Route::post('/administration/employee/update', 'Admin\EmplyeeController@update_employee')->name('employee_update');
Route::post('/administration/employee/upload/photo', 'Admin\EmplyeeController@upload_photo')->name('employee_upload_photo');
Route::post('/administration/employee/get/photo', 'Admin\EmplyeeController@get_photo')->name('employee_get_photo');
Route::post('/administration/employee/search/4/modal', 'Admin\EmplyeeController@search_4_modal')->name('employee_search_4_modal');

Route::post('/administration/user', 'Admin\UserController@index')->name('user_index');
Route::post('/administration/user/reset/password', 'Admin\UserController@reset_password')->name('reset_password');
Route::post('/administration/user/register', 'Admin\UserController@new_user1')->name('user_new1');
Route::post('/administration/user/new', 'Admin\UserController@new_user')->name('user_new');
Route::post('/administration/user/update', 'Admin\UserController@update_user')->name('user_update');
Route::post('/administration/user/myprofile', 'Admin\UserController@myprofile')->name('user_myprofile');
Route::post('/administration/user/update_password', 'Admin\UserController@update_password')->name('user_update_password');
Route::post('/administration/user/get_profile_image/base64', 'Admin\UserController@user_get_profile_image_base64')->name('user_get_profile_image_base64');

Route::post('/administration/surepay', 'Admin\SurePayController@index')->name('surepay_index');
Route::post('/administration/surepay/GetBilling', 'Admin\SurePayController@GetBilling')->name('surepay_get_billing');

// **************************************************************************************************************************
// Application Routes
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
Route::post('{Mod_App}/Administration/File/Customer', 'Application\Admin\File\CustomerController@index')->name('customer_index');
Route::post('{Mod_App}/Administration/File/Customer/new', 'Application\Admin\File\CustomerController@new_customer')->name('new_customer');
Route::post('{Mod_App}/Administration/File/Customer/update', 'Application\Admin\File\CustomerController@update_customer')->name('update_customer');

Route::post('{Mod_App}/Administration/File/Supplier', 'Application\Admin\File\SupplierController@index')->name('supplier_index');
Route::post('{Mod_App}/Administration/File/Supplier/new', 'Application\Admin\File\SupplierController@new_supplier')->name('new_supplier');

// **************************************************************************************************************************
// (End Of) => Application Routes
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// **************************************************************************************************************************
// Form Sample
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
Route::post('/FormSample/FileUpload', 'FormSample\FileUploadController@index');
Route::post('/FormSample/FileUpload/FormUploader', 'FormSample\FileUploadController@FormUploader');

// **************************************************************************************************************************
// (End Of) => Form Sample
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


// **************************************************************************************************************************
// PHYSICAL DOCUMENT ARCHIVE (AUDIT) Routes waks
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
Route::post('/audit/archive/groups/{status?}', [Audit\GroupController::class, 'index']);

Route::post('/audit/archive/transactions', [Audit\TransactionController::class, 'index']);
Route::post('/audit/archive/transaction/store/{type}', [Audit\TransactionController::class, 'store']);
Route::post('/audit/archive/transaction/show', [Audit\TransactionController::class, 'show']);
Route::post('/audit/archive/transaction/insertDocument/{transaction_id}', [Audit\TransactionController::class, 'insert_document']);
Route::post('/audit/archive/transaction/receipt', [Audit\TransactionController::class, 'receipt']);
Route::post('/audit/archive/transaction/dayEndReport', [Audit\TransactionController::class, 'day_end_report']);

Route::post('/audit/archive/locations', [DocumentArchive\LocationController::class, 'index']);
Route::post('/audit/archive/location/store', [DocumentArchive\LocationController::class, 'store']);

Route::post('/audit/archive/library/documentTypes', [Audit\LibraryController::class, 'document_types']);

Route::post('/audit/archive/external/branch/branches', [Audit\External\BranchController::class, 'branches']);

Route::post('/audit/archive/external/business_units', [Audit\External\BusinessUnitController::class, 'index']);
Route::post('/audit/archive/external/business_unit/show/{id?}', [Audit\External\BusinessUnitController::class, 'show']);
Route::post('/audit/archive/external/business_unit/attachDoctypes', [Audit\External\BusinessUnitController::class, 'attach_doctypes']);

// **************************************************************************************************************************
// (End Of) => PHYSICAL DOCUMENT ARCHIVE (AUDIT) Routes
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// PHYSICAL DOCUMENT ARCHIVE (HEAD OFFICE) Routes waks
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

Route::post('headOffice/archive/documents', [InHouse\DocumentArchive\HeadOffice\DocumentController::class, 'index']);
Route::post('headOffice/archive/document/show/{document_id}', [InHouse\DocumentArchive\HeadOffice\DocumentController::class, 'show']);
Route::post('headOffice/archive/transaction/store/{document_id?}', [InHouse\DocumentArchive\HeadOffice\TransactionController::class, 'store']);

Route::post('headOffice/archive/documents/print/summaryReport', [InHouse\DocumentArchive\HeadOffice\DocumentController::class, 'print_summary_report']);
Route::post('headOffice/archive/document/print/details', [InHouse\DocumentArchive\HeadOffice\DocumentController::class, 'print_details']);

// **************************************************************************************************************************
// (End Of) => PHYSICAL DOCUMENT ARCHIVE (HEAD OFFICE) Routes
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// PHYSICAL DOCUMENT ARCHIVE (LEGAL) Routes waks
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
Route::post('/legal/archive/documents', [InHouse\DocumentArchive\Legal\DocumentController::class, 'index']);

Route::post('/legal/archive/folders', [InHouse\DocumentArchive\Legal\FolderController::class, 'index']);
Route::post('/legal/archive/folder/show/{folder_id}', [InHouse\DocumentArchive\Legal\FolderController::class, 'show']);

Route::post('/legal/archive/transactions', [InHouse\DocumentArchive\Legal\TransactionController::class, 'index']);
Route::post('/legal/archive/transaction/store/{type}', [InHouse\DocumentArchive\Legal\TransactionController::class, 'store']);
// **************************************************************************************************************************
// (End Of) => PHYSICAL DOCUMENT ARCHIVE (LEGAL) Routes
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// Manufacturing [PRODUCTION] waks
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

  // ALLAN
// Route::post('/Manufacturing/Production/item_entry', 'Manufacturing\Production\Item\ItemController@summary');
// Route::post('/Manufacturing/Production/item_entry/new', 'Manufacturing\Production\Item\ItemController@new_record');
// Route::post('/Manufacturing/Production/item_entry/update', 'Manufacturing\Production\Item\ItemController@update_record');

// Route::post('/Manufacturing/Production/wood_material_request', [InHouse\Manufacturing\WoodMaterialRequestController::class, 'summary']);
// Route::post('/Manufacturing/Production/wood_material_request/new', [InHouse\Manufacturing\WoodMaterialRequestController::class, 'new_record']);
// Route::post('/Manufacturing/Production/wood_material_request/update', [InHouse\Manufacturing\WoodMaterialRequestController::class, 'update_record']);

  // FRANKLIN
Route::post('/mf/manufacturing/parts_catalogues', [InHouse\Manufacturing\PartsCatalogueController::class, 'index_old']);
Route::post('/mf/manufacturing/parts_catalogue/show/{catalogue_id}', [InHouse\Manufacturing\PartsCatalogueController::class, 'show_old']);

Route::post('/mf/manufacturing/job_order/requests', [InHouse\Manufacturing\JobOrderController::class, 'index_old']);


// ************************************************************************************************************************
// (End Of) => Manufacturing [PRODUCTION]
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// START [ z005 ] BUSINESS UNIT
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

Route::post('/z005/business_units', [BusinessUnit\BusinessUnitController::class, 'index'])->name('z005.business_units');
Route::post('/z005/business_unit/show={id}', [BusinessUnit\BusinessUnitController::class, 'show'])->name('z005.business_unit.show');
Route::post('/z005/business_unit/z010_attaching_document_types', [BusinessUnit\BusinessUnitController::class, 'z010v1_attaching_document_types'])->name('z005.business_unit.z010_attaching_document_types');

Route::post('/z005/z010/document_attachments/{bu_id}', [BusinessUnit\BusinessUnitController::class, 'z010_document_attached'])->name('z005.z010.document_attachments');
Route::post('/z005/z010/attaching_document_attachments', [BusinessUnit\BusinessUnitController::class, 'z010_attaching_document_attachments'])->name('z005.z010.attaching_document_attachments');

Route::post('/audit/archive/external/business_unit/attachDoctypes', [Audit\External\BusinessUnitController::class, 'attach_doctypes']);

Route::post('/z005/companies', [BusinessUnit\CompanyController::class, 'index'])->name('z005.companies');
Route::post('/z005/branch/show', [BusinessUnit\BranchController::class, 'show'])->name('z005.branch.show');

// **************************************************************************************************************************
// END > [ z005 ] BUSINESS UNIT
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// START [ z009 ] DOCUMENT ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

Route::post('/z009/systems', [SystemManagement\SystemController::class, 'index'])->name('z009.systems');

// **************************************************************************************************************************
// END > [ z009 ] DOCUMENT ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// START [ z010 ] DOCUMENT ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
use App\Models\z010_DocumentArchive\Location;

Route::get('/z010/documents/export_excel', [DocumentArchive\Audit\GroupController::class, 'export_excel'])->name('z010.documents.export_excel');

Route::post('/z010/document_types', [z010_DocumentArchive\DocumentTypeController::class, 'index'])->name('z010.document_types');

Route::post('/z010/transactions', [z010_DocumentArchive\TransactionController::class, 'index'])->name('z010.transactions');
Route::post('/z010/transaction/show={id}', [z010_DocumentArchive\TransactionController::class, 'show'])->name('z010.transaction.show');
Route::post('/z010/transaction/store', [z010_DocumentArchive\TransactionController::class, 'store'])->name('z010.transaction.store');
Route::post('/z010/transaction/receipt={id}', [z010_DocumentArchive\TransactionController::class, 'receipt'])->name('z010.transaction.receipt');

Route::post('/z010/batches', [z010_DocumentArchive\BatchController::class, 'index'])->name('z010.batches');
Route::post('/z010/document={id}', [z010_DocumentArchive\BatchController::class, 'show'])->name('z010.document.show');

Route::post('/z010/locations', [z010_DocumentArchive\LocationController::class, 'index'])->name('z010.locations');
Route::post('/z010/location/store', [z010_DocumentArchive\LocationController::class, 'store'])->name('z010.location.store');

Route::post('/z010/tools', [z010_DocumentArchive\ToolController::class, 'index'])->name('z010.tools');

Route::get('/z010/export/excel/transaction_summary', [z010_DocumentArchive\TransactionController::class, 'export_excel_transaction_summary'])->name('z010.export.excel.transaction_summary');
Route::get('/z010/export/excel/location_summary', [z010_DocumentArchive\LocationController::class, 'export_excel_location_summary'])->name('z010.export.excel.location_summary');
Route::get('/z010/export/excel/document_summary', [z010_DocumentArchive\BatchController::class, 'export_excel_document_summary'])->name('z010.export.excel.document_summary');
Route::get('/z010/view/excel/document_summary', [z010_DocumentArchive\BatchController::class, 'view_excel_document_summary'])->name('z010.view.excel.document_summary');

// **************************************************************************************************************************
// END > [ z010 ] DOCUMENT ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// START [ z011 ] FILE ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

Route::get('/z011/files/export_excel', [FileArchive\FileController::class, 'export_excel'])->name('z011.files.export_excel');
Route::post('/z011/file/receipt', [FileArchive\FileController::class, 'receipt'])->name('z011.files.receipt');
Route::post('/z011/file/transfer_location', [FileArchive\FileController::class, 'transfer_location'])->name('z011.file.transfer_location');

Route::post('/z011/locations', [FileArchive\LocationController::class, 'index'])->name('z011.locations');
Route::post('/z011/location/store', [FileArchive\LocationController::class, 'store'])->name('z011.location.store');

Route::post('/z011/category/store', [FileArchive\CategoryController::class, 'store'])->name('z011.category.store');

// **************************************************************************************************************************
// END > [ z011 ] FILE ARCHIVE
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------

// **************************************************************************************************************************
// START [ z013 ] MANUFACTURING (PRODUCTION)
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

Route::post('/z013/parts_catalogues', [Manufacturing\PartsCatalogueController::class, 'index'])->name('z013.parts_catalogues');
Route::post('/z013/parts_catalogue/show={id}', [Manufacturing\PartsCatalogueController::class, 'show'])->name('z013.parts_catalogue.show');
Route::post('/z013/parts_catalogue/store', [Manufacturing\PartsCatalogueController::class, 'store'])->name('z013.parts_catalogue.store');
Route::post('/z013/parts_catalogue/store_wood_part', [Manufacturing\PartsCatalogueController::class, 'store_wood_part'])->name('z013.parts_catalogue.store_wood_part');
Route::post('/z013/parts_catalogue/store_material', [Manufacturing\PartsCatalogueController::class, 'store_material'])->name('z013.parts_catalogue.store_material');
Route::post('/z013/parts_catalogue/store_item', [Manufacturing\PartsCatalogueController::class, 'store_item'])->name('z013.parts_catalogue.store_item');
Route::post('/z013/parts_catalogue/complete={id}', [Manufacturing\PartsCatalogueController::class, 'complete'])->name('z013.parts_catalogue.complete');

Route::post('/z013/job_orders/{department?}', [Manufacturing\JobOrderController::class, 'index'])->name('z013.job_orders');
Route::post('/z013/job_order/show={id}/{department?}', [Manufacturing\JobOrderController::class, 'show'])->name('z013.job_order.show');
Route::post('/z013/job_order/store', [Manufacturing\JobOrderController::class, 'store'])->name('z013.job_order.store');
Route::post('/z013/job_order/item_release/{job_order_id}/{department}', [Manufacturing\JobOrderController::class, 'item_release'])->name('z013.job_order.item_release');
Route::post('/z013/job_order/task/complete/{id}/{actual_quantity}', [Manufacturing\JobOrderTaskController::class, 'complete'])->name('z013.job_order.task.complete');


// **************************************************************************************************************************
// END > [ z013 ] MANUFACTURING (PRODUCTION)
// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

// --------------------------------------------------------------------------------------------------------------------------
