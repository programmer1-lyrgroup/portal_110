<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Legal Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class="text-muted" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folders"> Folder </a>
          </li>
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folder/show/{{$folder_id}}"> Details </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <a href="javascript:;" class="btn btn-light-danger font-weight-bolder btn-sm mr-3" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/documents">
        <i class="icon icon-md flaticon-delete-2"></i> Back
      </a>
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="javascript:;"
            class="btn btn-light-primary font-weight-bolder btn-sm mr-lg-5"
            id="button_header_actions_{{$ObjectSuffix}}"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
          <!--begin::Navigation-->
          <ul class="navi navi-hover py-5">
            <li class="navi-item" id="button_header_update_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/{{$folder_id}}">
                <span class="navi-icon"><i class="flaticon-edit-1 text-primary"></i></span>
                <span class="navi-text"> Update Folder </span>
              </a>
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/{{$folder_id}}">
                <span class="navi-icon"><i class="flaticon-file-1 text-success"></i></span>
                <span class="navi-text"> Insert Document </span>
              </a>
            </li>
            <li class="navi-separator my-3" id="button_header_print_separation_{{$ObjectSuffix}}"></li>
            <li class="navi-item" id="button_header_print_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" >
                <span class="navi-icon"><i class="flaticon2-print text-info"></i></span>
                <span class="navi-text"> Print </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="row mb-40">
      <div class="col-lg-8 col-12">
        <div class="row mb-5">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Folder Details </div>
                    <span class="svg-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <polygon points="0 0 24 0 24 24 0 24" />
                          <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                          <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                        </g>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="collapse show" id="collapse_HO_document_details_{{$ObjectSuffix}}" data-parent="#card_HO_document_details_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-6">
                        <div class="form-group row mb-1">
                          <div class="col-12">
                            <label class="col-form-label" for="text_seller_name_{{$ObjectSuffix}}"> SELLER'S NAME </label>
                            <input type="text" class="form-control" id="text_seller_name_{{$ObjectSuffix}}" disabled />
                          </div>
                        </div>
                        <div class="form-group row mb-1">
                          <div class="col-12">
                            <label class="col-form-label" for="text_buyer_name_{{$ObjectSuffix}}"> BUYER'S NAME </label>
                            <div class="border px-5 py-2">
                              <ul class="text-left pl-5 mb-0" id="text_buyer_name_{{$ObjectSuffix}}"></ul>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group row mb-1">
                          <div class="col-12">
                            <label class="col-form-label" for="text_folder_name_{{$ObjectSuffix}}"> FOLDER NAME </label>
                            <input type="text" class="form-control" id="text_folder_name_{{$ObjectSuffix}}" disabled />
                          </div>
                        </div>
                        <div class="form-group row mb-1">
                          <div class="col-12">
                            <label class="col-form-label" for="text_actual_paid_{{$ObjectSuffix}}"> ACTUAL DATE PAID </label>
                            <input type="text" class="form-control" id="text_actual_paid_{{$ObjectSuffix}}" disabled />
                          </div>
                        </div>
                        <div class="form-group row mb-1">
                          <div class="col-12">
                            <label class="col-form-label" for="text_location_{{$ObjectSuffix}}"> LOCATION OF PROPERTY </label>
                            <textarea class="form-control" id="text_location_{{$ObjectSuffix}}" disabled rows="2"></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Document List </div>
                    <span class="svg-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <polygon points="0 0 24 0 24 24 0 24" />
                          <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                          <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                        </g>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="collapse show" id="collapse_HO_document_details_{{$ObjectSuffix}}" data-parent="#card_HO_document_details_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_documents_{{$ObjectSuffix}}"></table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-12">
        <div class="row">
          <div class="col-12">
            <div class="card card-custom bgi-no-repeat gutter-b pb-20" id="card_status_{{$ObjectSuffix}}" style=" background-color: #1B283F; background-position: calc(100% + 0.5rem) calc(100% + 0.5rem); background-size: 100% auto; background-image: url(rhone-2.svg)">
              <div class="card-body pb-0">
                <h1 class="text-white display-4" id="text_status_{{$ObjectSuffix}}"> STATUS </h1>
                <div id="div_content_status_{{$ObjectSuffix}}"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_attached_files_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_attached_files_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="la la-files-o icon-md"></i> ATTACHED FILES </div>
                    <span class="svg-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <polygon points="0 0 24 0 24 24 0 24" />
                          <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                          <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                        </g>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="collapse show" id="collapse_HO_document_attached_files_{{$ObjectSuffix}}" data-parent="#card_HO_document_attached_files_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <div class="row" id="row_files_{{$ObjectSuffix}}">
                      <div class="col-12 mb-3">
                        <div class="dropzone dropzone-default dropzone-primary py-2" id="button_modal_upload_file_dropbox_{{$ObjectSuffix}}">
                          <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title"> This document has no attached file. Click to upload files. </h3>
                            <span class="dropzone-msg-desc"> Accepted file type image/* .pdf </span>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-6 col-lg-6 col-md-4 col-sm-6 mb-3">
                        <div class="card card-custom card-stretch">
                          <div class="card-body px-0 pb-0">
                            <a href="javascript:void(0);">
                              <div class="d-flex flex-column align-items-center text-wrap">
                                <img alt="" class="max-h-65px mb-8" src="assets/media/svg/files/jpg.svg" />
                                <p class="font-weight-bolder font-size-md text-dark-50 mb-0"> value.title </p>
                                <p class="font-weight-lighter font-size-sm text-break text-dark-50 mb-0"> value.file_name </p>
                                <p class="font-weight-light font-size-xm text-break text-dark-50"> value.file_size </p>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div> 
                </div>
              </div>
            </div> 
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_history_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_history__{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> HISTORY </div>
                    <span class="svg-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <polygon points="0 0 24 0 24 24 0 24" />
                          <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero" />
                          <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
                        </g>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="collapse show" id="collapse_HO_document_history__{{$ObjectSuffix}}" data-parent="#card_HO_document_history_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <div class="timeline timeline-1" id="div_document_history_{{$ObjectSuffix}}">
                      <div class="ml-0 timeline-sep bg-primary-opacity-20 border"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var index_folder_details = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix, CSRF_token, folder_id;

    let dt_documents;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init: function (pObjectSuffix, pCSRF_token, pFolderId) {
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        folder_id = pFolderId;

        index_folder_details.initiate_page();

      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++

        // +++++ init select +++++++++++++++++++++++++++++++++++
        
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await index_folder_details.init_data_table_documents();

        // +++++ init modals +++++++++++++++++++++++++++++++++++

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await index_folder_details.get_folder(folder_id).then( response => {
          console.log(response);
          jQuery(`#text_folder_name_${ObjectSuffix}`).val(response.name);
          jQuery(`#text_seller_name_${ObjectSuffix}`).val(response.seller);
          jQuery(`#text_location_${ObjectSuffix}`).val(response.location);
          jQuery(`#text_actual_paid_${ObjectSuffix}`).val(response.actual_paid);
          jQuery(`#text_remarks_${ObjectSuffix}`).val(response.remarks);

          jQuery.each(response.buyers, function (index, value) {
            jQuery(`#text_buyer_name_${ObjectSuffix}`).append(`<li class="text-hover-danger text-uppercase text-left pb-1">`+ value.name +`</li>`);
          });

          index_folder_details.fill_data_table_documents(response.documents);

          let status_bg_color, status_text_color;
          if (response.status==='UNRETURNED') { // UNRETURNED
            status_bg_color = 'bg-light-warning';
            status_text_color = 'text-warning';
          } else if (response.status==='IN') { // IN
            status_bg_color = 'bg-light-success';
            status_text_color = 'text-success';
          } else if (response.status==='OUT') { // OUT
            status_bg_color = 'bg-light-danger';
            status_text_color = 'text-danger';
          }
          // status card color (background)
          jQuery("#card_status_" + ObjectSuffix).addClass(status_bg_color);
          // status header color (text-color)
          jQuery("#text_status_" + ObjectSuffix).text(response.status).addClass(status_text_color);
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++

        // +++++ init validations ++++++++++++++++++++++++++++++

      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_documents : async function() {
        let table_name = `#table_documents_${ObjectSuffix}`;
        dt_documents = $(table_name).DataTable({
          responsive: false,
          Destroy:true,
          paging: false,
          searching: false,
          scrollY: false,
          scrollX: true,
          pageLength: -1,
          lengthMenu: [[30,50,100,250,500,-1], [30,50,100,250,500,"All"]],
          order: [[0,'asc']],
          columns:[
            { data: "document_id", title: "<b> # </b>"},
            { data: "documents_prepared", title: "<b> PREPARED </b>"},
            { data: "bir", title: "<b> BIR </b>"},
            { data: "actual", title: "<b> ACTUAL </b>"},
            { data: "copies", title: "<b> COPIES </b>"},
            { data: "remarks", title: "<b> REMARKS </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, searchable: false,
              render: function (data, type, row, meta) {
                return meta.row + 1;
              }
            },
            { targets: [1], className: 'text-left' },
            { targets: [2], width: 15 },
            { targets: [3], width: 15 },
            { targets: [4], width: 10 },
            { targets: [5], width: 10 }
          ] 
        });
        dt_documents.columns.adjust().draw();
      },

      fill_data_table_documents : async function(pData) {
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- FOR API --------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_folder : async function (folder_id) {
        let data;
        await axios(`{{url('/')}}/legal/archive/folder/show/${folder_id}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: {
            'folder_id': folder_id
          }
        }).then(response => {
          data = response.data.data;
        }).catch(error => { console.log(error); });
        return data;
      }
    };
  }();
</script>

<script type="text/javascript">
  index_folder_details.init("{{$ObjectSuffix}}","{{csrf_token()}}","{{$folder_id}}");
  try{
    document.title = "{{ config('app.project_name') }} | Document Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>