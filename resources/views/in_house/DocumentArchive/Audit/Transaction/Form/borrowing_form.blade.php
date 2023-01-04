<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">               
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <!--begin::Info-->
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Borrowing Form </mark></label>
    </div>
    <!--end::Info-->
    <!--begin::Toolbar-->
    <div class="d-flex align-items-center flex-wrap mr-2">
      <button type="button" class="btn btn-sm btn-danger mr-2"
        onclick="javascript:MainApp.setPage(this);"
        attr-href="{{url('/')}}/audit/archive/transactions"> 
        <i class="flaticon2-back-1 icon-lg"></i> Back 
      </button>
      @if($Transaction_New =='1')
      <button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
        <i class="la la-save icon-lg"></i> Save
      <!-- </button> -->
      @endif
    </div>
    <!--end::Toolbar-->
  </div>        
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <form class="form" id="form_borrowing_{{$ObjectSuffix}}">
      <div class="form-group row mb-4">
        <div class="col-12">
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionBorrowingForm_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseBorrowingDocumentInformation_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Borrowing Form </div>
                  <span class="svg-icon">
                    <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                        <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                      </g>
                    </svg>
                    <!--end::Svg Icon-->
                  </span>
                </div>
              </div>
              <div class="collapse show" id="collapseBorrowingDocumentInformation_{{$ObjectSuffix}}" data-parent="#accordionBorrowingForm_{{$ObjectSuffix}}">
                <div class="card-body">
                  <div class="form-group">
                    <div class="alert alert-custom alert-light-dark fade show pt-0 pb-0" role="alert">
                      <div class="alert-icon">
                        <i class="flaticon-warning"></i>
                      </div>
                      <div class="alert-text"> All fields with (<span class="text-danger">*</span>) are required. </div>
                      <div class="alert-close">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                          <span aria-hidden="true">
                            <i class="ki ki-close"></i>
                          </span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Reference Number <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" @if(!$Transaction_New) disabled @endif maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
                      <span class="form-text text-danger" id="text_error_rr_number_{{$ObjectSuffix}}"> This field is required! </span>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_date_{{$ObjectSuffix}}"> Reference Date <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" value="{{Carbon\Carbon::now()->isoFormat('MM/DD/Y')}}" placeholder="Month/Day/Year" @if(!$Transaction_New) disabled @endif id="text_rr_date_{{$ObjectSuffix}}" readonly />
                      <span class="form-text text-danger" id="text_error_rr_date_{{$ObjectSuffix}}"></span>
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-12">
                      <label class="col-form-label" for="text_remarks_{{$ObjectSuffix}}"> Remarks </label>
                      <input type="text" class="form-control" @if(!$Transaction_New) disabled @endif maxlength="80" id="text_remarks_{{$ObjectSuffix}}" />
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_received_by_{{$ObjectSuffix}}"> Received By <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control"  @if(!$Transaction_New) disabled @endif maxlength="80" id="text_received_by_{{$ObjectSuffix}}" />
                      <span class="form-text text-danger" id="text_error_received_by_{{$ObjectSuffix}}"> This field is required! </span>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_submitted_by_{{$ObjectSuffix}}"> Submitted By </label>
                      <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled id="text_submitted_by_{{$ObjectSuffix}}" />
                      <span class="form-text text-danger" id="text_error_submitted_by_{{$ObjectSuffix}}"> This field is required! </span>
                    </div>
                  </div>
                </div> <!-- div class="card-body" -->
              </div>
            </div> <!-- div class="card" -->
          </div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionBorrowingForm_{{$ObjectSuffix}}" -->
        </div>
      </div>
      <div class="form-group row mb-4">
        <div class="col-12">
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionAttachedDocuments_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseAttachedDocuments_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Documents </div>
                  <span class="svg-icon">
                    <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                        <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                      </g>
                    </svg>
                    <!--end::Svg Icon-->
                  </span>
                </div>
              </div>
              <div class="collapse show" id="collapseAttachedDocuments_{{$ObjectSuffix}}" data-parent="#accordionAttachedDocuments_{{$ObjectSuffix}}">
                <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
                  <div class="row">
                    <div class="col-12 mt-2 mb-2 ml-5 mr-5">
                      <button type="button" class="btn btn-primary mr-2" id="button_show_modal_select_available_groups_{{$ObjectSuffix}}"> Add Document </button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-12 mt-5">
                      <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_groups_{{$ObjectSuffix}}" style="width:100%">
                      </table>
                    </div>
                  </div>
                </div> <!-- div class="card-body" -->
              </div>
            </div> <!-- div class="card" -->
          </div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionAttachedDocuments_{{$ObjectSuffix}}" -->
        </div>
      </div>
    </form>
  </div>
</div>
 <!-- Modal Available Documents -->
<div class="modal fade" id="div_modal_available_group_list_form_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="h5_modal_title_{{$ObjectSuffix}}"> Available Documents </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
      <!--   <div class="row pb-4 pt-4">
          <div class="col-3 pr-0">
            <label class="col-form-label" for="text_search_business_unit_{{$ObjectSuffix}}"> Business Unit: </label>
            <select class="form-control" id="text_search_business_unit_{{$ObjectSuffix}}" style="width: 100%;">
              <option value=""> ALL </option>
              @foreach(App\Models\DocumentArchive\Audit\External\BranchModel::distinct()->orderBy('business_unit', 'ASC')->get(['business_unit','bu_code']) as $business_unit)
                <option> {{ $business_unit->business_unit }} </option>
              @endforeach
            </select>
          </div>
          <div class="col-3 pr-0">
            <label class="col-form-label" for="text_search_branch_code_{{$ObjectSuffix}}"> Brach Name: </label>
            <select class="form-control" id="text_search_branch_code_{{$ObjectSuffix}}" style="width: 100%;">
              <option value=""> ALL </option>
              <option value="Davao City"> Davao </option>
              <option value="Tagum City"> Tagum </option>
              @foreach(App\Models\DocumentArchive\Audit\External\BranchModel::distinct()->orderBy('branch_dept', 'ASC')->get(['branch_dept','bchdept_code']) as $branch)
                <option> {{ $branch->branch_dept }} </option>
              @endforeach
            </select>
          </div>
          <div class="col-3 pr-0">
            <label class="col-form-label" for="text_search_type_code_{{$ObjectSuffix}}"> Document Type: </label>
              <select class="form-control" id="text_search_type_code_{{$ObjectSuffix}}" style="width: 100%;">
              <option value=""> ALL </option>
              @foreach(App\Models\DocumentArchive\Audit\LibraryModel::select(['GroupNo','LibCode','Description'])->where('GroupNo',1)->get() as $document_type)
                <option> {{ $document_type->Description }} </option>
              @endforeach
            </select>
          </div>
          <div class="col-3 pr-0">
            <label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}"> Date (Range): </label>
            <div class='input-group' id='div_date_range_{{$ObjectSuffix}}'>
              <input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" placeholder="Select date range" readonly/>
            </div>
          </div>
        </div> -->
        <div class="row">
          <div class="col-12">
            <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline mt-0" id="table_available_groups_{{$ObjectSuffix}}" style="width:100%">
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="button_sumbit_selected_groups_{{$ObjectSuffix}}" data-dismiss="modal">
          <i class="fas fa-check-square"></i> Done
        </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  "use strict";
  var borrowing_document_form_CRUD = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;

    let ObjectSuffix;
    let CSRF_token;

    let table_name_groups;
    let table_name_available_groups;

      // --------------------------------------------------------------------------------------------
      // -- Borrowing Details variables
      // --------------------------------------------------------------------------------------------
      
      // given data
      let arr_available_groups = [];
      let arr_selected_groups = [];
      let arr_group_ids = [];
      let arr_groups = [];
      let arr_document_ids = [];

      // data table
      let dt_documents;
      let dt_available_groups;

      // transaction
      let rr_number = "";
      let rr_date = moment().format('MM/DD/YYYY');
      let received_by = "";
      let submitted_by = "";
      let remarks = "";

      // group
      let group_business_unit;
      let group_branch;
      let group_document_type;

      // --------------------------------------------------------------------------------------------
      // -- END => Borrowing Details variables
      // --------------------------------------------------------------------------------------------

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    
    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        table_name_groups = '#table_groups_' + ObjectSuffix;
        table_name_available_groups = '#table_available_groups_' + ObjectSuffix;

        // +++++ init date range +++++++++++++++++++++++++++++++
        borrowing_document_form_CRUD.init_datepicker("#text_rr_date_" + ObjectSuffix);
        // // +++++++++++++ FOR FILTER ++++++++++++++++++
        // borrowing_document_form_CRUD.init_date_object();

        // +++++ init select +++++++++++++++++++++++++++++++++++
        borrowing_document_form_CRUD.init_select2("#text_search_business_unit_" + ObjectSuffix, "ALL");
        borrowing_document_form_CRUD.init_select2("#text_search_branch_code_" + ObjectSuffix, "ALL");
        borrowing_document_form_CRUD.init_select2("#text_search_type_code_" + ObjectSuffix, "ALL");

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        borrowing_document_form_CRUD.init_data_table_groups();
        
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        borrowing_document_form_CRUD.init_modal_available_group_list_form();
        
        // +++++ Set Default value +++++++++++++++++++++++++++++
        borrowing_document_form_CRUD.default_transaction_form();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_show_modal_select_available_groups_" + ObjectSuffix).on("click",function() {
          MainApp.unblockUI();
          jQuery("#div_modal_available_group_list_form_" + ObjectSuffix).modal('toggle');
        });

        jQuery(table_name_available_groups + ' tbody').on('click','tr', function () {
          jQuery(this).toggleClass('selected');
        });
        
        jQuery('#button_sumbit_selected_groups_' + ObjectSuffix).click( function () {
          arr_selected_groups = dt_available_groups.rows('.selected').data();

          // insert all selected documents to documents table
          arr_selected_groups.each( function ( value, index ) {
            arr_groups.push(value);
            arr_group_ids.push(value.group_id);
            $.each( value.documents, function( index, value ) {
              arr_document_ids.push(value.document_id);
            });
          });

          // remove all selected documents to available documents table
          for (var i = arr_groups.length - 1; i >= 0; i--) {
            arr_available_groups = jQuery.grep(arr_available_groups, function(value) {
              return value.group_id != arr_groups[i].group_id;
            });
          }
          borrowing_document_form_CRUD.fill_data_table_groups(arr_groups);
          borrowing_document_form_CRUD.fill_data_table_available_groups(arr_available_groups);

          // clear filter
          jQuery("#text_search_business_unit_" + ObjectSuffix).val('').trigger('change');
          jQuery("#text_search_branch_code_" + ObjectSuffix).val('').trigger('change');
          jQuery("#text_search_type_code_" + ObjectSuffix).val('').trigger('change');
        });
        
        jQuery("#button_save_" + ObjectSuffix).on("click",function() {
          if (borrowing_document_form_CRUD.validate_data_for_transaction()) borrowing_document_form_CRUD.save_borrowing_form();
          else Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong!' });
        });

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
        jQuery('#text_search_business_unit_' + ObjectSuffix).on('change',function(){
          dt_available_groups.column(0).search($(this).val()).draw();
        });

        jQuery('#text_search_branch_code_' + ObjectSuffix).on('change',function(){
          dt_available_groups.column(1).search($(this).val()).draw();
        });

        jQuery('#text_search_type_code_' + ObjectSuffix).on('change',function(){
          dt_available_groups.column(2).search($(this).val()).draw();
        });
      }, // End of init:function()

      // -------------------------------------------------------------------------------------
      // -- INIT DATA TABLES -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_groups:function () {
        try{
          dt_documents = $(table_name_groups).DataTable({
            responsive: true,
            Destroy:true,
            paging: false,
            searching: false,
            lengthMenu: [[-1], ["All"]],
            order: [[1,'asc']],
            columns:[
              {
                data: null,
                defaultContent: `
                  <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-light-danger btn-icon" id="button_remove_document" title='Remove Document'>
                      <i class="la la-trash"></i>
                    </button>
                  </div>`,
                title: "<b>ACTION</b>"
              },
              { data: "branch.business_unit", title: "<b> BU </b>"},
              { data: "branch.branch_dept", title: "<b> BRANCH </b>"},
              { data: "document_type.Description", title: "<b> DOCUMENT TYPE </b>"},
              { data: "month_year", title: "<b> DATE </b>"},
              { data: "location", title: "<b> LOCATION </b>"},
              { data: "group_id", title: "<b>IDs</b>"},
              { data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ],
            columnDefs:[
              { targets: [0], width: 5, searchable: false, orderable: false },
              { targets: [1], width: 100, searchable: true, orderable: true },
              { targets: [2], width: 100, searchable: true, orderable: true },
              { targets: [3], width: 100, searchable: true, orderable: true },
              { targets: [4], width: 50, searchable: true, orderable: true,
                render : function(data, row, type, meta) {
                  return moment(data).format('Y-MM-DD');
                }
              },
              { targets: [5], width: 100, searchable: false, orderable: false },
              { targets: [6], width: 50, visible: false, searchable: false, orderable: false },
              { targets: [7], width: 170, visible: false, searchable: false, orderable: false }
            ] 
          }); // (End Of) => dt_documents.DataTable
          dt_documents.columns.adjust().draw();
          borrowing_document_form_CRUD.action_data_table_groups();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_groups:function(pData){
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

      action_data_table_groups:function () {
        jQuery(table_name_groups + " tbody").on('click',"button#button_remove_document", function(e){
          var nRow = jQuery(this).parents('tr')[0];
          var aData = dt_documents.row(nRow).data();
          Swal.fire({
            title: 'Do you want remove this Document?',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: 'Remove',
            confirmButtonColor: '#d14529',
            denyButtonText: `Cancel`,
            denyButtonColor: '#3085d6'
          }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {

              // INSERT DOCUMENT IN AVAILABLE DOCUMENT
              arr_available_groups.push(aData);
              // REMOVE DOCUMENT
              arr_groups.splice(dt_documents.row(nRow).index(), 1);
              arr_group_ids.splice(dt_documents.row(nRow).index(), 1);
              $.each(aData.documents, function( index, value1 ) {
                arr_document_ids = jQuery.grep(arr_document_ids, function(value2) {
                  return value2 != value1.document_id;
                });
              });
              // UPDATE TABLES 
              borrowing_document_form_CRUD.fill_data_table_groups(arr_groups);
              borrowing_document_form_CRUD.fill_data_table_available_groups(arr_available_groups);

              Swal.fire('Removed!', '', 'success');
            } else if (result.isDenied) {
              Swal.fire({ icon: 'info', title: 'This Document safe!', showConfirmButton: false, timer: 1100 });
            }
          })
        });
      },

      init_data_table_available_groups:function () {
        try{
          dt_available_groups = $(table_name_available_groups).DataTable({
            responsive: true,
            Destroy:true,
            paging: false,
            searching: false,
            "lengthMenu": [[-1], ["All"]],
            "order": [[0,'asc']],
            columns:[
              { data: "branch.business_unit", title: "<b> BU </b>"},
              { data: "branch.branch_dept", title: "<b> BRANCH </b>"},
              { data: "document_type.Description", title: "<b> DOCUMENT TYPE </b>"},
              { data: "month_year", title: "<b> DATE </b>"},
              { data: "location", title: "<b> LOCATION </b>"},
              { data: "group_id", title: "<b>IDs</b>"},
              { data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ],
            columnDefs:[
              { targets: [0], width: 100, searchable: true, orderable: true },
              { targets: [1], width: 100, searchable: true, orderable: true },
              { targets: [2], width: 100, searchable: true, orderable: true },
              { targets: [3], width: 50, searchable: true, orderable: true,
                render : function(data, row, type, meta) {
                  return moment(data).format('Y-MM-DD');
                }
              },
              { targets: [4], width: 100, visible: false, searchable: false, orderable: false },
              { targets: [5], width: 50, visible: false, searchable: false, orderable: false },
              { targets: [6], width: 170, visible: false, searchable: false, orderable: false }
            ],
            select: {
               style: 'multi'
            }
          }); // (End Of) => dt_available_groups.DataTable
          // dt_available_groups.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_available_groups:function(pData){
        dt_available_groups.search('').columns().search('').clear().draw();
        dt_available_groups.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- DATES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_datepicker : function (pDateId) {
        jQuery(pDateId).datepicker({
            autoclose: true
            ,changeMonth: true
            ,changeYear: true
            ,format: 'mm/dd/yyyy'
            ,orientation: "bottom auto"
            ,endDate:"{{ date_format(new  \DateTime(),'m-d-Y') }}"
        });
      },

      // // +++++++++++++ FOR FILTER ++++++++++++++++++
      // init_date_object:function(){
      //   var server_date_now = "{{ Carbon\Carbon::now()->format('m/d/Y') }}";
      //   var date_start = ("{{ session('incoming_date_from','') == ''}}") ? moment(server_date_now).startOf('day').subtract(59,'days') : moment("{{ session('incoming_date_from') }}").startOf('day');
      //   var date_end = ("{{ session('incoming_date_to','') == ''}}") ? moment(server_date_now).endOf('day') : moment("{{ session('incoming_date_to') }}").endOf('day');

      //   $("#div_date_range_" + ObjectSuffix + " .form-control").val( date_start.format('MM/DD/YYYY') + ' - ' + date_end.format('MM/DD/YYYY') );
      //   $("#div_date_range_" + ObjectSuffix ).daterangepicker(
      //     { // (Begin) => Option
      //     ranges: {
      //       'Today':[moment(server_date_now).startOf('day'), moment(server_date_now).endOf('day')]
      //       ,'Last 7 Days':[moment(server_date_now).startOf('day').subtract(6, 'days'), date_end]
      //       ,'Last 15 Days':[moment(server_date_now).subtract(14, 'days'), date_end]
      //       ,'Last 30 Days':[moment(server_date_now).subtract(29, 'days'), date_end]
      //       ,'Month to Date':[moment(server_date_now).startOf('month'), date_end]
      //       ,'Last Month':[moment(server_date_now).subtract(1, 'month').startOf('month'), moment(server_date_now).subtract(1, 'month').endOf('month')]
      //       ,'Last 60 Days':[moment(server_date_now).subtract(59, 'days'), date_end]
      //       ,'Year to Date':[moment(server_date_now).startOf('year'), date_end]
      //       ,'Last Year to Date':[moment(server_date_now).subtract(1, 'year').startOf('year'), date_end]
      //       ,'StartDate to Cur. Date':[moment("2010/01/01").startOf('year'), date_end]
      //     }
      //     ,"showDropdowns": true
      //       ,"showWeekNumbers": false
      //       ,"timePicker": true
      //     ,"alwaysShowCalendars":true
      //     ,"autoApply":true
      //     ,"linkedCalendars":false
      //     ,"startDate": date_start
      //     ,"endDate": moment(server_date_now).endOf('day')
      //     ,"maxDate": moment(server_date_now).endOf('day')
      //     } // // (End) => Option
      //     ,function(start, end, label){
      //       $('#div_date_range_{{$ObjectSuffix}} .form-control').val( start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
      //     } // (End Of) => function(start, end, label)
      //   ).on('show.daterangepicker', function(ev, picker){
      //    var cTime = $(".calendar-time");
      //    var cLTime = $(cTime[0]).children();
      //    $.each(eval(cLTime), function (obj, val){
      //      $(val)
      //      .attr("disabled","disabled")
      //      .css({"cursor":"not-allowed"});
      //    });
         
      //    var cRTime = $(cTime[1]).children();
      //    $.each(eval(cRTime), function (obj, val){
      //       $(val)
      //      .attr("disabled","disabled")
      //      .css({"cursor":"not-allowed"});
      //    });
      //   });
      // },

      // -------------------------------------------------------------------------------------
      // -- INIT SELECTIONS -----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_select2 : function (pSelectId, pPlaceHolder = null) {
        jQuery(pSelectId).select2({placeholder: pPlaceHolder, allowClear: true });
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal_available_group_list_form:function(){
        jQuery("#div_modal_available_group_list_form_" + ObjectSuffix).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
        borrowing_document_form_CRUD.init_data_table_available_groups();
        borrowing_document_form_CRUD.get_data_available_groups();
      },

      // -------------------------------------------------------------------------------------
      // -- GET DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_available_groups : function () {
        try{
          if(search_lookup==1){return;}
          search_lookup=1;
          if(xhr && xhr.readystate != 4) {xhr.abort();}
          MainApp.blockUI();
          xhr = $.ajax({
            type: "post",
            url: "{{url('/')}}/audit/archive/groups/IN",
            data: {
              _token: CSRF_token,
              business_unit: group_business_unit,
              branch: group_branch,
              document_type: group_document_type
            },
            success:function(response){
              search_lookup=0;
              MainApp.unblockUI();
              arr_available_groups = response.data;
              borrowing_document_form_CRUD.fill_data_table_available_groups(arr_available_groups);
            }
            ,error: function(xhr, exception,errorThrown){
              search_lookup=0;
              MainApp.unblockUI();
              let msg = '';
              if (xhr.status === 0) {
                msg = 'Not connected.\n Verify your Network.';
              } else if (xhr.status == 404) {
                msg = "Page not found!";
              } else if (xhr.status == 500) {
                msg =  'Internal Server Error [500].';
              } else if (exception === 'parsererror') {
                msg = 'Requested JSON parse failed.';
              } else if (exception === 'timeout') {
                msg = 'Time out error.';
              } else if (exception === 'abort') {
                msg = 'Ajax request aborted.';
              } else {
                msg = 'Uncaught Error.\n' + xhr.responseText;
              }
              localStorage.clear();
              MainApp.alertErrorBasic(msg);
            }
          }); // end of  xhr = $.ajax(
        }catch(e){
         MainApp.alertErrorBasic(e);
        }
      },

      // -------------------------------------------------------------------------------------
      // -- FOR SAVING FORM ------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      save_borrowing_form:function(){
        try{
          Swal.fire({
            title: 'Do you want to save this Transaction?',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: 'Save',
            denyButtonText: `Cancel`,
          }).then((result) => {
            if (result.isConfirmed) {
              if(search_lookup==1){return;}
              search_lookup=1;
              if(xhr && xhr.readystate != 4) {xhr.abort();}
              MainApp.blockUI();
              xhr = $.ajax({
                type: "post",
                url: "{{url('/')}}/audit/archive/transaction/store/tt003", 
                data: {
                  _token: CSRF_token,
                  rr_number: rr_number,
                  rr_date: rr_date,
                  submitted_by: submitted_by,
                  received_by: received_by,
                  remarks: remarks,
                  document_ids: arr_document_ids,
                  group_ids: arr_group_ids,
                },
                success:function(response){
                  search_lookup=0;
                  MainApp.unblockUI();
                  if (response.success) {
                    Swal.fire('Saved!', '', 'success')
                    //redirect
                    let aHref = document.createElement("a");
                    aHref.setAttribute("href", "javascript:void(0);");
                    aHref.setAttribute("class", "hide");
                    aHref.setAttribute("attr-href", "{{url('/')}}/audit/archive/transactions");
                    aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
                    aHref.click();
                    aHref.remove();
                  } else {
                    Swal.fire({ icon: 'error', title: 'Oops...', text: 'Error: 500!' });
                    console.log("ERROR: Response");
                    console.log(response);
                  }
                }
                ,error: function(xhr, exception,errorThrown){
                  search_lookup=0;
                  MainApp.unblockUI();
                  let msg = '';
                  if (xhr.status === 0) {
                    msg = 'Not connected.\n Verify your Network.';
                  } else if (xhr.status == 404) {
                    msg = "Page not found!";
                  } else if (xhr.status == 500) {         
                    msg =  'Internal Server Error [500].';
                  } else if (exception === 'parsererror') {
                    msg = 'Requested JSON parse failed.';
                  } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                  } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                  } else {
                    msg = 'Uncaught Error.\n' + xhr.responseText;
                  }
                  localStorage.clear();
                  MainApp.alertErrorBasic(msg);
                }
              }); // end of  xhr = $.ajax(
            } else if (result.isDenied) {
              Swal.fire('Transaction NOT saved!', '', 'info')
            }
          });
        }catch(e){
         MainApp.alertErrorBasic(e);
        }
      },
      
      // -------------------------------------------------------------------------------------
      // -- DEFAULT FORM FUNCTION ------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      default_transaction_form : function () {
        jQuery("#text_rr_number_" + ObjectSuffix).removeClass('is-invalid');
        jQuery("#text_error_rr_number_" + ObjectSuffix).hide();

        jQuery("#text_rr_date_" + ObjectSuffix).removeClass('is-invalid');
        jQuery("#text_error_rr_date_" + ObjectSuffix).hide();

        jQuery("#text_received_by_" + ObjectSuffix).removeClass('is-invalid');
        jQuery("#text_error_received_by_" + ObjectSuffix).hide();

        jQuery("#text_submitted_by_" + ObjectSuffix).removeClass('is-invalid');
        jQuery("#text_error_submitted_by_" + ObjectSuffix).hide();

        jQuery("#table_groups_" + ObjectSuffix).removeClass('border border-danger');
        jQuery("#table_error_groups_" + ObjectSuffix).hide();
        arr_groups = [];
      },

      // -------------------------------------------------------------------------------------
      // -- GENERAL FUNCTION -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_data_for_transaction:function(){
        rr_number = $("#text_rr_number_" + ObjectSuffix).val().trim();
        rr_date = $("#text_rr_date_" + ObjectSuffix).val().trim();
        remarks = $("#text_remarks_" + ObjectSuffix).val().trim();
        received_by = $("#text_received_by_" + ObjectSuffix).val().trim();
        submitted_by = $("#text_submitted_by_" + ObjectSuffix).val().trim();

        if (rr_number && rr_date && received_by && submitted_by && arr_groups.length > 0) return true;
        if (rr_number) {
          jQuery("#text_rr_number_" + ObjectSuffix).removeClass('is-invalid');
          jQuery("#text_error_rr_number_" + ObjectSuffix).hide();
        } else {
          jQuery("#text_rr_number_" + ObjectSuffix).addClass('is-invalid');
          jQuery("#text_error_rr_number_" + ObjectSuffix).show();
        }
        if (rr_date) {
          if (moment(rr_date).isBetween(moment().subtract(5, 'days').format('YYYY-MM-DD'), moment().add(1,'day').format('YYYY-MM-DD'))) {
            jQuery("#text_rr_date_" + ObjectSuffix).removeClass('is-invalid');
            jQuery("#text_error_rr_date_" + ObjectSuffix).hide();
          } else {
            jQuery("#text_rr_date_" + ObjectSuffix).addClass('is-invalid');
            jQuery("#text_error_rr_date_" + ObjectSuffix).show();
            jQuery("#text_error_rr_date_" + ObjectSuffix).text('Invalid Date!');
          }
        } else {
          jQuery("#text_rr_date_" + ObjectSuffix).addClass('is-invalid');
          jQuery("#text_error_rr_date_" + ObjectSuffix).show();
          jQuery("#text_error_rr_date_" + ObjectSuffix).text('This field is required!');
        }
        if (received_by) {
          jQuery("#text_received_by_" + ObjectSuffix).removeClass('is-invalid');
          jQuery("#text_error_received_by_" + ObjectSuffix).hide();
        } else {
          jQuery("#text_received_by_" + ObjectSuffix).addClass('is-invalid');
          jQuery("#text_error_received_by_" + ObjectSuffix).show();
        }
        if (submitted_by) {
          jQuery("#text_submitted_by_" + ObjectSuffix).removeClass('is-invalid');
          jQuery("#text_error_submitted_by_" + ObjectSuffix).hide();
        } else {
          jQuery("#text_submitted_by_" + ObjectSuffix).addClass('is-invalid');
          jQuery("#text_error_submitted_by_" + ObjectSuffix).show();
        }
        if (arr_groups.length) {
          jQuery("#table_groups_" + ObjectSuffix).removeClass('border border-danger');
          jQuery("#table_error_groups_" + ObjectSuffix).hide();
        } else {
          jQuery("#table_groups_" + ObjectSuffix).addClass('border border-danger');
          jQuery("#table_error_groups_" + ObjectSuffix).show();
        }
        return false;
      }
    };
  }();
</script>
<script type="text/javascript">
  borrowing_document_form_CRUD.init("{{ $ObjectSuffix }}","{{ csrf_token() }}");
  try{
    document.title = "{{ config('app.project_name') }} | Borrowing Form ";
    jQuery("#hidden_page_load").val("borrowing_document_form_CRUD");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
