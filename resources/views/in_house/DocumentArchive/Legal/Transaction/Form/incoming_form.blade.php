<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Legal Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folders"> Folder </a>
          </li>
          <li class="breadcrumb-item">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/transaction/store/tt001"> Incoming Form </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <a href="javascript:;" class="btn btn-light-danger font-weight-bolder btn-sm mr-3" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folders">
        <i class="icon icon-md flaticon-delete-2"></i> Back
      </a>
      <a href="javascript:;" class="btn btn-light-success font-weight-bolder btn-sm mr-3" id="save_form_{{$ObjectSuffix}}">
        <i class="icon icon-md flaticon-interface-10"></i> Save
      </a>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="row mb-40">
      <div class="col-lg-3 col-12">
        <form class="row form mb-5" id="form_transaction_{{$ObjectSuffix}}">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Incoming Form </div>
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
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_incoming_rr_number_{{$ObjectSuffix}}"> RR NUMBER </label>
                        <input type="text" name="text_incoming_rr_number" class="form-control" id="text_incoming_rr_number_{{$ObjectSuffix}}" autocomplete="off" maxlength="15" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_incoming_rr_date_{{$ObjectSuffix}}"> RR DATE </label>
                        <input type="text" name="text_incoming_rr_date" class="form-control" id="text_incoming_rr_date_{{$ObjectSuffix}}" placeholder="Month / Day / Year" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_incoming_submitted_by_{{$ObjectSuffix}}"> SUBMITTED BY: </label>
                        <input type="text" name="text_incoming_submitted_by" class="form-control" id="text_incoming_submitted_by_{{$ObjectSuffix}}" maxlength="30" disabled />
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-12">
                        <label class="col-form-label" for="text_incoming_remarks_{{$ObjectSuffix}}"> REMARKS </label>
                        <input type="text" name="text_incoming_remarks" class="form-control" id="text_incoming_remarks_{{$ObjectSuffix}}" autocomplete="off" maxlength="50" disabled />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="col-lg-9 col-12">
        <div class="row">
          <div class="col-12">
            <div class="card card-custom gutter-b">
              <div class="card-header border-0 py-1">
                <h3 class="card-title align-items-start flex-column">
                  <span class="card-label mt-2 font-weight-bolder text-dark"> Incoming Folder </span>
                  <span class="text-muted mt-2 font-weight-bold font-size-sm"> Total: 5 folders </span>
                </h3>
                <div class="card-toolbar">
                  <button type="button" class="btn btn-success font-weight-bolder font-size-sm" id="show_create_folder_form_modal"> Create New Folder </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-5" id="incoming_folders"></div>
      </div>
    </div>
  </div>
</div>
<!-- Modal Create Folder Form -->
<div class="modal fade" id="div_modal_create_folder_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="h5_modal_title_{{$ObjectSuffix}}"> Incoming Folder Information </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <form class="form mb-5" id="form_folder_{{$ObjectSuffix}}">
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="text_folder_name_{{$ObjectSuffix}}"> Folder Name <span style="color:red;"> *</span></label>
              <input type="text" name="text_folder_name" class="form-control" id="text_folder_name_{{$ObjectSuffix}}" autocomplete="off" disabled >
            </div>
            <div class="col-6">
              <label class="col-form-label" for="text_folder_seller_name_{{$ObjectSuffix}}"> Seller Name <span style="color:red;"> *</span></label>
              <input type="text" name="text_folder_seller_name" class="form-control" id="text_folder_seller_name_{{$ObjectSuffix}}" autocomplete="off" disabled >
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-12">
              <label class="col-form-label" for="text_folder_buyer_names_{{$ObjectSuffix}}"> Buyer Names <span style="color:red;"> *</span></label>
              <input type="text" name="text_folder_buyer_names" class="form-control tagify" id="text_folder_buyer_names_{{$ObjectSuffix}}" data-blacklist='.NET,PHP' />
            </div>
          </div>
          <div class="form-group row mb-1">
          <div class="col-4">
            <label for="text_folder_actual_paid_date_{{$ObjectSuffix}}"> Actual Date Paid <span style="color:red;"> *</span></label>
            <input type="text" name="text_folder_actual_paid_date" class="form-control" id="text_folder_actual_paid_date_{{$ObjectSuffix}}" disabled >
          </div>
          <div class="col-8">
            <label for="text_folder_location_of_property_{{$ObjectSuffix}}"> Location of Property <span style="color:red;"> *</span></label>
            <input type="text" name="text_folder_location_of_property" class="form-control" id="text_folder_location_of_property_{{$ObjectSuffix}}" disabled >
          </div>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="button_add_folder_{{$ObjectSuffix}}">
          <i class="fas fa-check-square"></i> Done
        </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>
<!-- Modal Create Folder's Documents Form -->
<div class="modal fade" id="div_modal_create_folder_document_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target text-uppercase bg-warning" id="text_status_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 100px;"> Folder 1 </div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Incoming Documents </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <form class="form mb-5" id="form_document_{{$ObjectSuffix}}">
          <div class="form-group row">
            <div class="col-4">
              <label for="text_document_prepared_{{$ObjectSuffix}}"> Documents Prepared </label>
              <input type="text" name="document_prepared" class="form-control" id="text_document_prepared_{{$ObjectSuffix}}">
            </div>
            <div class="col-2">
              <label for="text_document_bir_{{$ObjectSuffix}}"> BIR </label>
              <input type="text" name="bir" class="form-control" id="text_document_bir_{{$ObjectSuffix}}">
            </div>
            <div class="col-2">
              <label for="text_document_actual_{{$ObjectSuffix}}"> Actual </label>
              <input type="text" name="actual" class="form-control" id="text_document_actual_{{$ObjectSuffix}}">
            </div>
            <div class="col-2">
              <label for="text_document_copies_{{$ObjectSuffix}}"> Copies </label>
              <input type="text" name="copies" class="form-control" id="text_document_copies_{{$ObjectSuffix}}">
            </div>
            <div class="col-2">
              <button type="button" class="btn btn-block btn-primary" id="button_add_document_{{$ObjectSuffix}}"> Add Document </button>
            </div>
          </div>
        </form>
        <div class="row">
          <div class="col-12">
            <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%;" id="dt_folder_documents_{{$ObjectSuffix}}"></table>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="button_add_documentsssssss_{{$ObjectSuffix}}" data-dismiss="modal">
          <i class="fas fa-check-square"></i> Done
        </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var incoming_CRU = function(){  
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;

    let table_name_folder_documents;
    let dt_folder_documents;

    // forms
    let data_validate_transaction_form, data_validate_folder_form, data_validate_document_form;

      // --------------------------------------------------------------------------------------------
      // -- Incoming Details variables
      // --------------------------------------------------------------------------------------------
      // incoming info
      let incomings, rr_number, submitted_by, remarks;
      let rr_date = moment().format('MM/DD/YYYY');

      // folder info
      let arr_folders = [];
      let data_folder_name;
      let data_folder_seller_name;
      let data_folder_buyer_names;
      let data_folder_actual_paid_date;
      let data_folder_location_of_property;

      let arr_folder_documents = [];

      // incoming attached documents
      let attached_documents = [];

      let attached_document_date;
      let document_id = null;
      
      // --------------------------------------------------------------------------------------------
      // -- END => Incoming Details variables
      // --------------------------------------------------------------------------------------------

    // ----------------------------------------------------------------------------------------------
    // -- Private Functions -------------------------------------------------------------------------
    // ----------------------------------------------------------------------------------------------
    let pfn_input_tagify = async function(id_name) {
      let input = document.getElementById(id_name);
      let tagify = new Tagify(input, {
          whitelist: [],
          blacklist: []
        });

      // "remove all tags" button event listener
      // document.getElementById('button_clear_buyer_names_' + ObjectSuffix).addEventListener('click', onRemoveAll);
      // document.getElementById('button_add_folder_' + ObjectSuffix).addEventListener('click', onRemoveAll);

      // Chainable event listeners
      tagify.on('add', onAddTag)
          .on('remove', onRemoveTag)
          .on('input', onInput)
          .on('edit', onTagEdit)
          .on('invalid', onInvalidTag)
          .on('click', onTagClick)
          .on('dropdown:show', onDropdownShow)
          .on('dropdown:hide', onDropdownHide)

      // tag added callback
      function onAddTag(e) {
        console.log("onAddTag: ", e.detail);
        console.log("original input value: ", input.value)
        data_folder_buyer_names = tagify.value;
        // tagify.off('add', onAddTag) // exmaple of removing a custom Tagify event
      }

      // tag remvoed callback
      function onRemoveTag(e) {
        console.log(e.detail);
        console.log("tagify instance value:", tagify.value)
        data_folder_buyer_names = tagify.value;
      }

      // on character(s) added/removed (user is typing/deleting)
      function onInput(e) {
        console.log(e.detail);
        console.log("onInput: ", e.detail);
      }

      function onTagEdit(e) {
        console.log("onTagEdit: ", e.detail);
      }

      // invalid tag added callback
      function onInvalidTag(e) {
        console.log("onInvalidTag: ", e.detail);
      }

      // invalid tag added callback
      function onTagClick(e) {
        console.log(e.detail);
        console.log("onTagClick: ", e.detail);
      }

      function onDropdownShow(e) {
        console.log("onDropdownShow: ", e.detail)
      }

      function onDropdownHide(e) {
        console.log("onDropdownHide: ", e.detail)
      }

      function onRemoveAll () {
        tagify.removeAllTags();
      }
    };

    let enable_transaction_form = async function (disable = false) {
      jQuery(`#text_incoming_rr_number_${ObjectSuffix}`).prop('disabled', disable);
      jQuery(`#text_incoming_rr_date_${ObjectSuffix}`).prop('disabled', disable).prop('readonly', !disable);
      jQuery(`#text_incoming_submitted_by_${ObjectSuffix}`).prop('disabled', disable);
      jQuery(`#text_incoming_remarks_${ObjectSuffix}`).prop('disabled', disable);
    };

    let enable_folder_form = async function (disable = false) {
      jQuery(`#text_folder_name_${ObjectSuffix}`).prop('disabled', disable);
      jQuery(`#text_folder_seller_name_${ObjectSuffix}`).prop('disabled', disable);
      jQuery(`#text_folder_actual_paid_date_${ObjectSuffix}`).prop('disabled', disable).prop('readonly', !disable);
      jQuery(`#text_folder_location_of_property_${ObjectSuffix}`).prop('disabled', disable);
    };

    let set_transaction_form_data = async function () {
      jQuery(`#text_incoming_rr_number_${ObjectSuffix}`).val('');
      jQuery(`#text_incoming_rr_date_${ObjectSuffix}`).val('');
      jQuery(`#text_incoming_submitted_by_${ObjectSuffix}`).val('');
      jQuery(`#text_incoming_remarks_${ObjectSuffix}`).val('');
    };

    let set_folder_form_data = async function () {
      jQuery("#text_folder_name_" + ObjectSuffix ).val('');
      jQuery("#text_folder_buyer_names_" + ObjectSuffix ).val('');
      jQuery("#text_folder_seller_name_" + ObjectSuffix ).val('');
      jQuery("#text_folder_actual_paid_date_" + ObjectSuffix ).val('');
      jQuery("#text_folder_location_of_property_" + ObjectSuffix ).val('');
    };

    let get_folder_form_data = async function () {
      let arr_folder_buyer_names = [];

      jQuery.each(data_folder_buyer_names, function( key, value ) {
        arr_folder_buyer_names.push({ "id": null, "name": value.value });
      });

      return {
        name: jQuery(`#text_folder_name_${ObjectSuffix}`).val(),
        seller_name: jQuery(`#text_folder_seller_name_${ObjectSuffix}`).val(),
        buyer_names: arr_folder_buyer_names, 
        actual_paid: jQuery(`#text_folder_actual_paid_date_${ObjectSuffix}`).val(),
        location_of_property: jQuery(`#text_folder_location_of_property_${ObjectSuffix}`).val()
      };
    };
    
    return{
      init : function (pObjectSuffix) {
        ObjectSuffix = pObjectSuffix;

        table_name_folder_documents = '#dt_folder_documents_' + ObjectSuffix;

        incoming_CRU.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_add_folder_" + ObjectSuffix).on('click', function () {
          data_validate_folder_form.validate().then( async response => {
            if (response === 'Valid') {
              let data = await get_folder_form_data()
              await incoming_CRU.fn_add_folder(data).then( function () {
                incoming_CRU.grid_display_folders();
              });
              jQuery("#div_modal_create_folder_" + ObjectSuffix).modal('hide');
            }
          });
        });

        jQuery("#button_add_document_" + ObjectSuffix).on('click', function () {
          data_validate_document_form.validate().then( async response => {
            if (response === 'Valid') {
              // let data = await get_folder_form_data()
              // await incoming_CRU.fn_add_folder(data).then( function () {
              //   incoming_CRU.grid_display_folders();
              // });
              // jQuery("#div_modal_create_folder_" + ObjectSuffix).modal('hide');
            }
              alert(`Document Validation: ${response}`);
          });
        });

        

        jQuery("#show_create_folder_form_modal").click( function (e) {
          jQuery("#div_modal_create_folder_" + ObjectSuffix).modal('toggle');

          // folders.unshift({
          //   "document_id": 1,
          //   "date": 'attached_document_date'
          // });

          // // insert all selected documents to documents table
          // arr_selected_groups.each( function ( value, index ) {
          //   arr_groups.push(value);
          //   arr_group_ids.push(value.group_id);
          //   $.each( value.documents, function( index, value ) {
          //     arr_document_ids.push(value.document_id);
          //   });
          // });

          // console.log(folders);
        });

        jQuery("#save_form_" + ObjectSuffix).click( function (e) {
          data_validate_transaction_form.validate().then( function (response) {
              console.log('response');
              console.log(response); // Valid/Invalid
            if(response === 'Valid') { 
              incoming_CRU.save_form().then( function () {
                enable_transaction_form(false);
                enable_folder_form(false);
              });
            } else {
              Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
            }
          });

          // incoming_CRU.save_form();
        });
        
      },
      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init data ++++++++++++++++++++++++++++++++++++
        incoming_CRU.grid_display_folders();

        // +++++ init dates +++++++++++++++++++++++++++++++++++
        incoming_CRU.init_datepicker(`#text_incoming_rr_date_${ObjectSuffix}`, null, moment());
        incoming_CRU.init_datepicker(`#text_folder_actual_paid_date_${ObjectSuffix}`, null, moment());

        // +++++ init select ++++++++++++++++++++++++++++++++++

        // +++++ init maxlenght +++++++++++++++++++++++++++++++

        // +++++ init tables ++++++++++++++++++++++++++++++++++

        // +++++ init forms +++++++++++++++++++++++++++++++++++
        pfn_input_tagify('text_folder_buyer_names_' + ObjectSuffix);
        enable_transaction_form().then( () => { set_transaction_form_data(); });
        
        incoming_CRU.init_modal("#div_modal_create_folder_" + ObjectSuffix).then( function () {
          enable_folder_form();
        });

        incoming_CRU.init_data_table_folder_documents().then(() => {
          incoming_CRU.fill_data_table_folder_documents(arr_folder_documents)
        });

        // +++++ init validations ++++++++++++++++++++++++++++++
        incoming_CRU.transaction_form_validate();
        incoming_CRU.folder_form_validate();
        incoming_CRU.document_form_validate();

        // +++++ init maxlenght ++++++++++++++++++++++++++++++++++++
        incoming_CRU.validate_maxlength(`#text_incoming_rr_number_${ObjectSuffix}`);
        incoming_CRU.validate_maxlength(`#text_incoming_submitted_by_${ObjectSuffix}`);
        incoming_CRU.validate_maxlength(`#text_incoming_remarks_${ObjectSuffix}`);
        
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_folder_documents : async function() {
        dt_folder_documents = $(table_name_folder_documents).DataTable({
          responsive: true,
          Destroy:true,
          paging: false,
          searching: false,
          scrollX: false,
          pageLength: -1,
          lengthMenu: [[30,50,100,250,500,-1], [30,50,100,250,500,"All"]],
          order: [[0,'asc']],
          columns:[
            { data: "prepared", title: "<b> PREPARED </b>"},
            { data: "bir", title: "<b> BIR </b>"},
            { data: "actual", title: "<b> ACTUAL </b>"},
            { data: "copies", title: "<b> COPIES </b>"},
            { data: "document_id", title: "<b> Action </b>"}
          ],
          columnDefs:[
            { targets: [0] },
            { targets: [1], width: 15 },
            { targets: [2], width: 15 },
            { targets: [3], width: 10 },
            { targets: [4], width: 5, searchable: false,
              render: function (data, type, row, meta) {
                return meta.row + 1;
              }
            }
          ] 
        });
        dt_folder_documents.columns.adjust().draw();
      },

      fill_data_table_folder_documents : async function(pData) {
        dt_folder_documents.search('').columns().search('').clear().draw();
        dt_folder_documents.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- INIT DATES ----------------------------------------------------------------------- 
      // -------------------------------------------------------------------------------------
      init_datepicker : function (pDateId, startDate = null, endDate = null) {
        jQuery(pDateId).datepicker({
          todayHighlight: true,
          autoclose: true,
          changeMonth: true,
          todayBtn: "linked",
          clearBtn: true,
          todayHighlight: true,
          changeYear: true, 
          format: 'mm/dd/yyyy',
          orientation: "bottom auto",
          startDate: (startDate) ? startDate.format('MM/DD/Y') : startDate,
          endDate: (endDate) ? endDate.format('MM/DD/Y') : endDate 
        });
      },

      // -------------------------------------------------------------------------------------
      // -- FOR CREATING DOCUMENT ------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      add_attached_document:function(){
        attached_document_locations.unshift({ "name": jQuery("#text_document_location_" + ObjectSuffix ).val() });
        attached_document_date = jQuery("#text_document_date_" + ObjectSuffix ).val();
        attached_documents_type = jQuery.parseJSON(jQuery("#text_document_type_" + ObjectSuffix ).val());
        attached_documents_content_reference_name = jQuery("#text_document_content_reference_name_" + ObjectSuffix ).val();

        attached_documents.unshift({
          "document_id": null,
          "date": attached_document_date,
          "locations": attached_document_locations,
          "contents": attached_document_contents,
          "content_type": attached_documents_content_type,
          "content_reference_name": attached_documents_content_reference_name,
          "document_type": attached_documents_type,
          "type_code": attached_documents_type.LibCode,
        });
        console.log(attached_documents);

        jQuery("#text_document_location_" + ObjectSuffix ).val('')
        jQuery("#text_document_type_" + ObjectSuffix ).val('');
        attached_document_locations = [];
        attached_document_contents = [];
      },

      // -------------------------------------------------------------------------------------
      // -- FOR API --------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      save_form : async function () {
        rr_number = jQuery("#text_incoming_rr_number_" + ObjectSuffix).val();
        rr_date = jQuery("#text_incoming_rr_date_" + ObjectSuffix).val();
        submitted_by = jQuery("#text_incoming_submitted_by_" + ObjectSuffix).val();
        remarks = jQuery("#text_incoming_remarks_" + ObjectSuffix).val();

        console.log(rr_number, rr_date, submitted_by, remarks);

        await axios("{{url('/')}}/legal/archive/transaction/store/tt001", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            rr_number: rr_number,
            rr_date: rr_date,
            submitted_by: submitted_by,
            remarks: remarks,
            attached_folders: arr_folders
          })
        }).then(response => {
          console.log(response);
        }).catch(error => { console.log(error); });
      },

      add_attached_document_content:function(){
        if (jQuery("#text_document_content_reference_number_end_" + ObjectSuffix ).val() === 'series') {
          attached_document_content_reference_number_start = parseInt(jQuery("#text_document_content_reference_number_start_" + ObjectSuffix ).val());
          attached_document_content_reference_number_end = parseInt(jQuery("#text_document_content_reference_number_end_" + ObjectSuffix ).val());
          if (attached_document_content_reference_number_start > attached_document_content_reference_number_end) {
            $("#text_document_content_reference_number_start_" + ObjectSuffix).addClass("is-invalid");
            $("#text_document_content_reference_number_end_" + ObjectSuffix).addClass("is-invalid");
            MainApp.alertErrorBasic('Error: Reference number start must less than or equal to reference number end!');
          } else if (!attached_document_content_reference_number_start || !attached_document_content_reference_number_end) {
            MainApp.alertErrorBasic('Error: Input Required!');
          } else {
            attached_document_contents.unshift({
              "document_content_id": null,
              "reference_number_end": attached_document_content_reference_number_end,
              "reference_number_start": attached_document_content_reference_number_start
            });
            incoming_CRU.fill_data_table_document_content(attached_document_contents); // for updating datatable
            $("#text_document_content_reference_number_start_" + ObjectSuffix).removeClass("is-invalid");
            $("#text_document_content_reference_number_end_" + ObjectSuffix).removeClass("is-invalid");
            jQuery("#text_document_content_reference_number_start_" + ObjectSuffix ).val('');
            jQuery("#text_document_content_reference_number_end_" + ObjectSuffix ).val('');
          }
        } else {
          attached_document_content_reference_number = parseInt(jQuery("#text_document_content_reference_number_" + ObjectSuffix ).val());
        }
      },

      // -------------------------------------------------------------------------------------
      // -- OTHER FUNCTION -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      fn_add_folder : async function (data) {
        arr_folders.unshift({
          "id": null,
          "name": data.name,
          "seller": data.seller_name,
          "buyers": data.buyer_names,
          "actual_date_paid": data.actual_paid,
          "location_of_property": data.location_of_property,
          "documents": [
            /*{
              "id": 1,
              "documents_prepared": "prepared 1",
              "bir": "2033000",
              "actual": "",
              "copies": "3",
              "remarks": "kremaiorejlj"
            },
            {
              "id": 2,
              "documents_prepared": "prepared 2",
              "bir": "",
              "actual": "2033000",
              "copies": "43",
              "remarks": null
            },
            {
              "id": 3,
              "documents_prepared": "prepared 3",
              "bir": "2033000",
              "actual": "2033000",
              "copies": "16",
              "remarks": null
            }*/
          ]
        });
      },

      grid_display_folders : function () {

        async function open_modal_sss() {
          jQuery("#div_modal_create_folder_document_" + ObjectSuffix).modal('toggle');
        };
      
        jQuery('#incoming_folders').empty();
        jQuery.each( arr_folders, function( key, value ) {
          let folder_buyers = '';
          jQuery.each( value.buyers, function( key, value ) {
            folder_buyers += `<li class="text-dark-50 text-hover-primary font-weight-bold">`+ value.name +`</li>`;
          });

          jQuery('#incoming_folders').append(`
            <div class="col-4">
              <div class="card card-custom gutter-b card-stretch">
                <div class="card-header border-0 ribbon ribbon-clip ribbon-right">
                  <div class="ribbon-target text-break font-weight-bold font-size-h4 pr-4" style="bottom: 5px;">
                    <span class="ribbon-inner bg-info"></span> ${value.name}
                  </div>
                </div>
                <div class="card-body pt-2 d-flex flex-column justify-content-between" id="asdfsdfsaf">
                  <ul class="list-unstyled mb-3">
                    <li class="mb-4"><span class="text-dark-75 font-weight-bolder"> Seller </span>
                      <ul class="pl-7">
                        <li class="text-dark-50 text-hover-primary font-weight-bold">`+ value.seller +`</li>
                      </ul>
                    </li>
                    <li class="mb-4"><span class="text-dark-75 font-weight-bolder"> Buyer </span>
                      <ul class="pl-7">
                        ${folder_buyers}
                      </ul>
                    </li>
                    <li class="mb-4"><span class="text-dark-75 font-weight-bolder"> Actual Date Paid </span>
                      <ul class="pl-7">
                        <li class="text-dark-50 text-hover-primary font-weight-bold"> ${moment(value.actual_date_paid).format('MMMM DD, Y')} </li>
                      </ul>
                    </li>
                    <li class="mb-4"><span class="text-dark-75 font-weight-bolder"> Location of Property </span>
                      <ul class="pl-7">
                        <li class="text-dark-50 text-hover-primary font-weight-bold"> ${value.location_of_property} </li>
                      </ul>
                    </li>
                  </ul>
                  <button type="button" class="btn btn-block btn-sm btn-light-primary font-weight-bolder text-uppercase py-4" id="open_modal_documents${key}">
                    ( ${value.documents.length} ) Document Attached
                  </button>
                </div>
              </div>
            </div>
          `);
          jQuery('#open_modal_documents'+key).on('click', function () {
            jQuery(`#div_modal_create_folder_document_${ObjectSuffix}`).modal('toggle');
          });
        });

          console.log(arr_folders);


        // jQuery("#incoming_folders").on('click',"button#button_edit_incoming_details", function(e){
        //   console.log(jQuery(this));
        //   console.log('opejsadfklsdlkaf');
          
        //   jQuery("#div_modal_create_folder_document_" + ObjectSuffix).modal('show');


        //   // var nRow = jQuery(this).parents('tr')[0];
        //   // var aData = dt_transactions.row( nRow ).data();
        //   // console.log(aData);
        //   // jQuery("#label_confirmed_by_" + ObjectSuffix)
        //   //   .text((aData.type === 'INCOMING')?"Encoder Name":(aData.type === 'BORROW')?"Borrower":(aData.type === 'RETURN')?"Return By": "ConfirmedBy");
        //   // jQuery("#text_detail_rr_number_" + ObjectSuffix).val(aData.reference_number);
        //   // jQuery("#text_detail_rr_date_" + ObjectSuffix).val(moment(aData.reference_date).format('MMMM DD, Y'));
        //   // jQuery("#text_details_location_" + ObjectSuffix).val(aData.groups[0].location);
        //   // jQuery("#text_details_remarks_" + ObjectSuffix).val(aData.remarks);
        //   // jQuery("#text_confirmed_by_" + ObjectSuffix).val(aData.received_by);
        //   // jQuery("#text_purpose_" + ObjectSuffix).val(aData.submitted_by);
        //   // jQuery("#text_status_" + ObjectSuffix).removeClass("bg-sucess bg-primary bg-warning bg-info bg-danger");
        //   // jQuery("#text_status_" + ObjectSuffix)
        //   //   .addClass((aData.type === 'INCOMING') ? "bg-success": (aData.type === 'BORROW') ? "bg-warning":(aData.type === 'RETURN') ? "bg-info": "bg-danger")
        //   //   .text(aData.type);

        //   // index_transactions_summary.fill_data_transaction_attached_group(aData.groups);

        //   // // get_data_transaction_details()
        //   // // call modal
        //   // MainApp.unblockUI();
        //   // jQuery("#div_modal_transaction_details_" + ObjectSuffix).modal('toggle');
        // });

          // jQuery('#open_modal_documents').on('click', function () {
          //   jQuery("#div_modal_create_folder_document_" + ObjectSuffix).modal('toggle');
          // });

          // console.log('value => ' + value.folder_name);
          // console.log('key => ' + key);


        // arr_selected_groups.each( function ( value, index ) {
        //   //   arr_groups.push(value);
        //   //   arr_group_ids.push(value.group_id);
        //   //   $.each( value.documents, function( index, value ) {
        //   //     arr_document_ids.push(value.document_id);
        //   //   });
        //   // });
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal : async function (modal_id) {
        jQuery(modal_id).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      transaction_form_validate : function () {
        data_validate_transaction_form = FormValidation.formValidation(
          document.getElementById("form_transaction_{{$ObjectSuffix}}"), {
            fields: {
              text_incoming_rr_number: {
                validators: {
                  notEmpty: { message: 'The customer name is required.' },
                  stringLength:{
                    min: 4, max: 15, message: `The RR Number must be more than 4 and less than 15 characters long.`
                  }
                }
              },
              text_incoming_rr_date: {
                validators: {
                  notEmpty: { message: 'The customer name is required.' }
                }
              },
              text_incoming_submitted_by: {
                validators: {
                  notEmpty: { message: 'The customer name is required.' },
                  stringLength:{
                    min: 4, max: 15,
                    message: `The RR Number must be more than 4 and less than 15 characters long.`
                  }
                }
              },
              text_incoming_remarks: {
                validators: {
                  stringLength:{
                    max: 50,
                    message: `The Remarks must be less than 50 characters long.`
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              }),
              excluded: new FormValidation.plugins.Excluded({
                excluded: function (field, ele, eles) {
                  return (field === "text_date_expiration_{{$ObjectSuffix}}" && $('#text_checkbox_date_expiration_{{$ObjectSuffix}}').is(":checked"));
                },
              }),
            }
          }
        );
      },

      folder_form_validate : function () {
        data_validate_folder_form = FormValidation.formValidation(
          document.getElementById("form_folder_{{$ObjectSuffix}}"), {
            fields: {
              text_folder_name: {
                validators: {
                  notEmpty: { message: 'The customer name is required.' },
                  stringLength:{
                    max: 20, message: `The RR Number must be more than 4 and less than 15 characters long.`
                  }
                }
              },
              text_folder_seller_name: {
                validators: {
                  notEmpty: { message: 'The Seller name is required.' },
                  stringLength:{
                    min: 5, max: 40,
                    message: `The Seller name must be more than 5 and less than 40 characters long.`
                  }
                }
              },
              text_folder_buyer_names: {
                validators: {
                  notEmpty: { message: 'The Buyer name is required.' }
                }
              },
              text_folder_actual_paid_date: {
                validators: {
                  notEmpty: { message: 'The Actual Paid is required.' },
                  stringLength:{
                    max: 20, message: `The Actual Paid must be less than 20 characters long.`
                  }
                }
              },
              text_folder_location_of_property: {
                validators: {
                  notEmpty: { message: 'The Location is required.' },
                  stringLength:{
                    max: 40, message: `The Actual Paid must be less than 40 characters long.`
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              }),
              excluded: new FormValidation.plugins.Excluded({
                excluded: function (field, ele, eles) {
                  return (field === "text_date_expiration_{{$ObjectSuffix}}" && $('#text_checkbox_date_expiration_{{$ObjectSuffix}}').is(":checked"));
                },
              }),
            }
          }
        );
      },

      document_form_validate : function () {
        data_validate_document_form = FormValidation.formValidation(
          document.getElementById("form_document_{{$ObjectSuffix}}"), {
            fields: {
              document_prepared: {
                validators: {
                  notEmpty: { message: 'This field is required.' },
                  stringLength:{
                    min: 4, max: 40,
                    message: `The RR Number must bse more than 4 and less than 40 characters long.`
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              }),
              excluded: new FormValidation.plugins.Excluded({
                excluded: function (field, ele, eles) {
                  return (field === "text_date_expiration_{{$ObjectSuffix}}" && $('#text_checkbox_date_expiration_{{$ObjectSuffix}}').is(":checked"));
                },
              }),
            }
          }
        );
      },

      validate_maxlength : function (input_id) {
        jQuery(input_id).maxlength({
          placement: 'bottom-left',
          warningClass: "label label-success label-rounded label-inline",
          limitReachedClass: "label label-warning label-rounded label-inline"
        });
      }
    };
  }();
</script>
<script type="text/javascript">
  incoming_CRU.init("{{ $ObjectSuffix }}");
  try{
    document.title = "{{ config('app.project_name') }} | Incoming Document Form ";
    jQuery("#hidden_page_load").val("incoming_CRU");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
