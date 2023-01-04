<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">               
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <!--begin::Info-->
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Borrowing Document Form </mark></label>
    </div>
    <!--end::Info-->
    <!--begin::Toolbar-->
    <div class="d-flex align-items-center flex-wrap mr-2">
      <button type="button" class="btn btn-sm btn-danger mr-2"
        onclick="javascript:MainApp.setPage(this);"
        attr-href="{{url('/')}}/legal/archive/transactions"> 
        <i class="flaticon2-back-1 icon-lg"></i> Back 
      </button>
      @if('1' =='1')
      <button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
        <i class="la la-save icon-lg"></i> Save
      </button>
      @endif
    </div>
    <!--end::Toolbar-->
  </div>        
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <form class="form" id="form_incoming_{{$ObjectSuffix}}">
      <div class="form-group row mb-4">
        <div class="col-12">
          <span style="color:red;">All fields with (*) are required.</span>
          <hr class="mt-0 mb-2" />
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionBorrowingForm_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseIncomingInformation_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Borrowing Documents Form </div>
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
              <div class="collapse show" id="collapseIncomingInformation_{{$ObjectSuffix}}" data-parent="#accordionBorrowingForm_{{$ObjectSuffix}}">
                <div class="card-body">
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> RR Number <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" @if($Transaction_New =='0') disabled="disabled" @endif maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_date_{{$ObjectSuffix}}"> RR Date <span style="color:red;"> *</span></label>
                      <div class="input-group">
                        <input type="text" class="form-control" placeholder="Month/Day/Year" @if($Transaction_New =='0') disabled="disabled" @endif id="text_rr_date_{{$ObjectSuffix}}" />
                        <div class="input-group-append">
                          <span class="input-group-text">
                            <i class="la la-calendar-check-o"></i>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Borrower's Name <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" @if($Transaction_New =='0') disabled="disabled" @endif maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Remarks </label>
                      <input type="text" class="form-control" @if($Transaction_New =='0') disabled="disabled" @endif maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Purpose <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" @if($Transaction_New =='0') disabled="disabled" @endif maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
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
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> List of Document </div>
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
                      <button type="button" class="btn btn-primary mr-2" id="button_add_document_show_modal_{{$ObjectSuffix}}">
                        Select Documents
                      </button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-12 mt-5">
                      <!--begin: Datatable -->
                      <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_attached_document_{{$ObjectSuffix}}" style="width:100%">
                      </table>
                      <!--end: Datatable-->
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

<div class="modal fade" id="div_modal_document_list_selection_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target text-uppercase bg-success" id="text_status_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 180px;"> AVAILABLE DOCUMENTS </div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Select Documents </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body p-3" style="padding-top: 10px;padding-bottom: 10px;">
        <table class="table table-bordered table-hover" id="table_document_list_section_{{$ObjectSuffix}}">
        <!-- <table class="table table-bordered table-hover table-checkable table-responsive" id="table_document_list_section_{{$ObjectSuffix}}"> -->
        </table>
      </div>
      <div class="modal-footer  p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="button_sumbit_selected_documents_{{$ObjectSuffix}}" data-dismiss="modal">
          <i class="fas fa-window-close"></i> Done
        </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  "use strict";
  var transaction_borrowing_form = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;

    let ObjectSuffix;
    let CSRF_token;

    let table_name_selected_document;
    let table_name_document_unreturn_list;

    let rr_number;
    let rr_date;
    let dt_selected_documents;
    let dt_document_list_selection;
    
    let selected_documents = [];
    let document_list_selection = [];
    let document_list_selected = [];
    
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    
    return{
      init:function(pObjectSuffix,pCSRF_token,pDate_now){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        table_name_selected_document = '#table_attached_document_' + ObjectSuffix;
        table_name_document_unreturn_list = '#table_document_list_section_' + ObjectSuffix;
        
        // init tables
        transaction_borrowing_form.init_data_table_attached_document();
        // init modals
        transaction_borrowing_form.init_modal_add_document_form();
        transaction_borrowing_form.get_document_for_selection();

        jQuery("#button_add_document_show_modal_" + ObjectSuffix).on("click",function() {
          MainApp.unblockUI();
          jQuery("#div_modal_document_list_selection_" + ObjectSuffix).modal('toggle');
          // incoming_CRU.fill_data_table_document_content(attached_document_contents);
        });

    
      }, // End of init:function(pObjectSuffix,pCSRF_token)


      // -------------------------------------------------------------------------------------
      // -- GENERAL --------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_document_for_selection:function () {
        
        transaction_borrowing_form.fill_data_table_document_list_selection([
          {
            "document_id": 1,
            "folder_id": 1,
            "prepared": "Extrjudicial Settlement of Estate with Sale (AGCR)",
            "bir": null,
            "actual": "3,800,000.00",
            "copies": "6 sets",
            "remarks": null,
            "status": "TEMP_OUT",
            "folder": {
              "folder_id": 1,
              "name":"Folder 12",
              "seller": "Jose Ibarrientos",
              "buyers": [
                { "buyes_id": 1, "folder_id": 1, "name": "Lorenzo Y. Rubinos Sr." },
                { "buyes_id": 2, "folder_id": 1, "name": "Lorenzo Y. Rubinos Sr." }
              ],
              "location_of_property": "Barrio of Mabaus, Carmen, Davao del Norte",
              "date_paid":"2021-12-05T16:00:00.000000Z"
            },
            "lastupdate": "2021-12-05T16:00:00.000000Z"          
          }
        ]);


        // if(search_lookup==1){return;}
        // search_lookup=1;
        // if(xhr && xhr.readystate != 4) {xhr.abort();}
        // MainApp.blockUI();
        // xhr = $.ajax({
        //   type: "post",
        //   url: "{{url('/')}}/archive/documents", 
        //   data: {
        //     _token: "{{ csrf_token() }}"
        //     ,date_from: moment().subtract(59,'days').format('MM/DD/YYYY')
        //     ,date_to: moment().format('MM/DD/YYYY')
        //     ,date_month_year_from: moment().subtract(59,'months').format('MM/DD/YYYY')
        //     ,date_month_year_to: moment().format('MM/DD/YYYY')
        //     ,branch_code: ''
        //     ,business_unit_code: ''
        //     ,type_code: ''
        //   },
        //   success:function(response){
        //     search_lookup=0;
        //     MainApp.unblockUI();
        //     document_list_selection = response.data;
        //     transaction_borrowing_form.fill_data_table_document_list_selection(document_list_selection);
        //   }
        //   ,error: function(xhr, exception,errorThrown){
        //     search_lookup=0;
        //     MainApp.unblockUI();
        //     let msg = '';
        //     if (xhr.status === 0) {
        //       msg = 'Not connected.\n Verify your Network.';
        //     } else if (xhr.status == 404) {
        //       msg = "Page not found!";
        //     } else if (xhr.status == 500) {
        //       msg =  'Internal Server Error [500].';
        //     } else if (exception === 'parsererror') {
        //       msg = 'Requested JSON parse failed.';
        //     } else if (exception === 'timeout') {
        //       msg = 'Time out error.';
        //     } else if (exception === 'abort') {
        //       msg = 'Ajax request aborted.';
        //     } else {
        //       msg = 'Uncaught Error.\n' + xhr.responseText;
        //     }
        //     localStorage.clear();
        //     MainApp.alertErrorBasic(msg);
        //   }
        // }); // end of  xhr = $.ajax(
      },

      // -------------------------------------------------------------------------------------
      // -- INIT DATA TABLES -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_attached_document : function () {
        try{
          dt_selected_documents = $(table_name_selected_document).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[6,'asc']],
            columns:[
              { data: "folder.name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "prepared", title: "<b> DOCUMENT PREPARED </b>"}
              ,{ data: "bir", title: "<b> BIR </b>"}
              ,{ data: "actual", title: "<b> ACTUAL </b>"}
              ,{ data: "copies", title: "<b> COPIES </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ],
            columnDefs:[
              { targets: [0],width: 100 },
              { targets: [1], width: 500 },
              { targets: [2], width: 100, searchable:false, orderable: true },
              { targets: [3], width: 100, searchable:false, orderable: true },
              { targets: [4],width: 80, searchable:false, orderable: true },
              { targets: [5],width: 170, visible: false, searchable: false, orderable: false,
                render: function (data, type, row, meta) { return moment(data).format('Y MMMM DD'); }
              },
              { targets: [6],width: 170, visible: false, searchable: false, orderable: false },
              { targets: [7],width: 170, visible: false, searchable: false, orderable: false }
            ] 
          }); // (End Of) => dt_selected_documents.DataTable
          dt_selected_documents.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_attached_document : function (pData) {
        dt_selected_documents.search('').columns().search('').clear().draw();
        dt_selected_documents.rows.add(pData).draw(true);
      },

      init_data_table_document_list_selection : function () {
        try{
          dt_document_list_selection = $(table_name_document_unreturn_list).DataTable({
            responsive: true,
            paging: false,
            searching: true,
            "lengthMenu": [[-1], ["All"]],
            "order": [[0,'asc']],
            columns:[
              { data: "folder.name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "prepared", title: "<b> DOCUMENT PREPARED </b>"}
              ,{ data: "bir", title: "<b> BIR </b>"}
              ,{ data: "actual", title: "<b> ACTUAL </b>"}
              ,{ data: "copies", title: "<b> COPIES </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ],
            columnDefs:[
              { targets: [0],width: 100 },
              { targets: [1], width: 500 },
              { targets: [2], width: 100, searchable:false, orderable: true },
              { targets: [3], width: 100, searchable:false, orderable: true },
              { targets: [4],width: 80, searchable:false, orderable: true },
              { targets: [5],width: 170, visible: false, searchable: false, orderable: false,
                render: function (data, type, row, meta) { return moment(data).format('Y MMMM DD'); }
              },
              { targets: [6],width: 170, visible: false, searchable: false, orderable: false },
              { targets: [7],width: 170, visible: false, searchable: false, orderable: false }
            ],
            select: {
               style: 'multi'
            },
          }); // (End Of) => dt_document_list_selection.DataTable
          dt_document_list_selection.columns.adjust().draw();

          $(table_name_document_unreturn_list + ' tbody').on( 'click', 'tr', function () {
              // $(this).toggleClass('table-primary');
              $(this).toggleClass('selected');
          } );
       
          $('#button_sumbit_selected_documents_' + ObjectSuffix).click( function () {
            let document_selected_id = [];
            document_list_selected = dt_document_list_selection.rows('.selected').data();

            // insert all selected documents to attached documents
            document_list_selected.each( function ( value, index ) {
              selected_documents.push(value);
              document_selected_id.push(value.document_id);
              console.log( 'Data in index: '+index+' is: '+value.document_id);
            });

            // // remove all selected documents to document selection
            for (var i = document_selected_id.length - 1; i >= 0; i--) {
              document_list_selection = jQuery.grep(document_list_selection, function(value) {
                return value.document_id != document_selected_id[i];
              });
            }

            transaction_borrowing_form.fill_data_table_attached_document(selected_documents);
            transaction_borrowing_form.fill_data_table_document_list_selection(document_list_selection);
          });
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_document_list_selection:function(pData){
        dt_document_list_selection.search('').columns().search('').clear().draw();
        dt_document_list_selection.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal_add_document_form:function(){
        jQuery("#div_modal_document_list_selection_" + ObjectSuffix).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
        transaction_borrowing_form.init_data_table_document_list_selection();
      }

      
    }; // End of return
  }(); // End of var transaction_borrowing_form = function()
</script>

<script type="text/javascript">
  transaction_borrowing_form.init("{{$ObjectSuffix}}","{{ csrf_token() }}","{{Carbon\Carbon::now()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Incoming Summary";
    $("#hidden_page_load").val("incoming");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
