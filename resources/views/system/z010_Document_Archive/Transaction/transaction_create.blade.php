<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h6 class="text-dark font-weight-bold my-1 mr-5"> Document Archive </h6>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.transactions') }}"> Transactions </a>
          </li>
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.transaction.store') }}"> Create Form </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-11 col-xxl-9">
        <div class="card card-custom">
          <div class="card-body">
            <form class="form " id="transaction_create_form_{{$ObjectSuffix}}">
              <div class="row pb-10">
                <div class="col-xl-12">
                  <div class="form-group row">
                    <div class="col-lg-9 col-xl-6">
                      <h3 class="mb-5 font-weight-bold text-dark"> Transaction Detials </h3>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Reference Number <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" name="text_transaction_number" class="form-control form-control-lg" id="text_transaction_number_{{$ObjectSuffix}}" maxlength="7" autocomplete="off"/>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Reference Date <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" name="text_transaction_date" class="form-control form-control-lg" id="text_transaction_date_{{$ObjectSuffix}}" maxlength="10" readonly />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Remarks </label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" name="text_transaction_remarks" class="form-control form-control-lg" id="text_transaction_remarks_{{$ObjectSuffix}}" maxlength="70" autocomplete="off" />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Type <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <select name="text_transaction_type" class="form-control form-control-lg" id="text_transaction_type_{{$ObjectSuffix}}" style="width: 100%" disabled>
                        <option value="IN" selected> INCOMING </option>
                        <option value="OUT"> OUTGOING </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row pb-5">
                <div class="col-xl-12">
                  <div class="form-group row">
                    <div class="col-lg-9 col-xl-6">
                      <h3 class="mb-5 font-weight-bold text-dark"> Document Details </h3>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Document Name <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <select name="text_document_name" class="form-control form-control-lg" id="text_document_name_{{$ObjectSuffix}}" style="width: 100%">
                        <option value="" disabled selected> --Select parts catalogue-- </option>
                        <option> Monthly Branch Documents </option>
                        <option> Treasury Disbursement </option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Document Type <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <select name="text_document_type" class="form-control form-control-lg" id="text_document_type_{{$ObjectSuffix}}" style="width: 100%">
                        <option value="" disabled selected> --Select parts catalogue-- </option>
                        <option> Check payments Documents </option>
                        <option> Financial Documents </option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Date (Month Year) <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" name="text_document_date" class="form-control form-control-lg" id="text_document_date_{{$ObjectSuffix}}" maxlength="14" readonly />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Locations <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <select name="text_document_location" class="form-control form-control-lg" id="text_document_location_{{$ObjectSuffix}}" style="width: 100%">
                        <option value="" disabled selected> --Select parts catalogue-- </option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Branch (store code) <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <select name="text_document_branch" class="form-control form-control-lg" id="text_document_branch_{{$ObjectSuffix}}" style="width: 100%">
                        <option value="" disabled selected> --Select parts catalogue-- </option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Attachments <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <table class="table table-borderless table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_document_attachments_{{$ObjectSuffix}}" style="width:100%"></table>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-xl-12">
                  <div class="form-group row">
                    <div class="col-lg-9 col-xl-6">
                      <h3 class="mb-5 font-weight-bold text-dark"> Responsible </h3>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Submitted By <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" name="text_responsible_submitted_by" class="form-control form-control-lg" id="text_responsible_submitted_by_{{$ObjectSuffix}}" maxlength="50" autocomplete="off"/>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-xl-3 col-lg-3 col-form-label"> Received by <i class="fas fa-asterisk text-danger icon-xs" data-toggle="tooltip" title="Require Field"></i></label>
                    <div class="col-lg-9 col-xl-9">
                      <input type="text" class="form-control form-control-lg" id="text_job_order_received_by_{{$ObjectSuffix}}" value="{{ Auth::user()->getProviderName() }}" disabled />
                      <span class="form-text text-info"> Auto fill with current user logged in. </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-between border-top mt-5 pt-8">
                <button type="submit" class="btn btn-light-success font-weight-bolder text-uppercase px-9 py-4 mr-2" id="button_preview_transaction_form_{{$ObjectSuffix}}"> Submit </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Job Order preview form -->
<div class="modal fade" id="div_modal_job_order_preview_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;" id="div_modal_body_job_order_preview_{{$ObjectSuffix}}"></div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-info font-weight-bold" id="button_create_transaction_form_{{$ObjectSuffix}}"><i class="fas fa-print"></i> Save </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Cancel </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var page_code = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let dt_document_attachments;
    let c_transaction_form;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let pfn_init_select2 = function (data = []) {
      $(data).each(function( index, value ) {
        $(value.input_id).select2({
          placeholder: value.place_holder,
          allowClear: true,
          dropdownAutoWidth : true,
          maximumSelectionLength: 20,
          matcher: modelSelectMatcher,
          templateResult: function(data) {
            var r = data.text.split('| ');
            var data_2 = r.length > 1 ? `<span class="label label-lg label-light-danger label-inline"> ${r[1]} </span>`:''; 
            var result = jQuery(`<div> ${r[0]} ${data_2} </div>`);
            return result;
          },
          templateSelection: function(data) {
            var r = data.text.split('| ');
            return r[0];
          }
        });
      });

      function modelSelectMatcher(params, data) {
        data.parentText = data.parentText || "";

        // Always return the object if there is nothing to compare
        if ($.trim(params.term) === '') return data;

        // Do a recursive check for options with children
        if (data.children && data.children.length > 0) {
          // Clone the data object if there are children
          // This is required as we modify the object to remove any non-matches
          var match = $.extend(true, {}, data);

          // Check each child of the option
          for (var c = data.children.length - 1; c >= 0; c--) {
            var child = data.children[c];
            child.parentText += data.parentText + " " + data.text;

            var matches = modelSelectMatcher(params, child);

            // If there wasn't a match, remove the object in the array
            if (matches == null) match.children.splice(c, 1);
          }

          // If any children matched, return the new object
          if (match.children.length > 0) return match;

          // If there were no matching children, check just the plain object
          return modelSelectMatcher(params, match);
        }

        // If the typed-in term matches the text of this term, or the text from any parent term, then it's a match.
        var original = (data.parentText + ' ' + data.text).toUpperCase();
        var term = params.term.toUpperCase();

        // Check if the text contains the term
        if (original.indexOf(term) > -1) return data;

        // If it doesn't contain the term, don't return anything
        return null;
      }
    };

    // ----------------------------------------------------- API ---------------
    let pfn_api = async function (link, pdata = null) {
      return await axios(`${link}`, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let f_get_data_api_companies = async function () {
      return await pfn_api(`{{ route('z005.companies') }}`).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let f_get_data_api_business_unit_document_attachments = async function (bu_id) {
      return await pfn_api("{{ route('z005.z010.document_attachments', ['bu_id' => ':bu_id']) }}".replace(':bu_id', bu_id)).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let f_get_data_api_locations = async function () {
      return await pfn_api("{{ route('z010.locations') }}").catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let f_create_data_api_transaction = async function () {
      let form_data = await f_get_transaction_form_input_fields();
      await pfn_api(`{{ route('z010.transaction.store') }}`, {
        document_location_id: form_data.document_location_id,
        document_branch_code: form_data.document_branch_code,
        document_name: form_data.document_name,
        document_type: form_data.document_type,
        document_date: form_data.document_date,
        document_attachment_ids: form_data.document_attachment_ids,
        transaction_number: form_data.transaction_number,
        transaction_date: form_data.transaction_date,
        transaction_type: form_data.transaction_type,
        transaction_remarks: form_data.transaction_remarks,
        transaction_submitted_by: form_data.submitted_by
      }).then( async response => {
        await $(`#div_modal_job_order_preview_${ObjectSuffix}`).modal('hide');
        if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
        else {
          await pfn_api(`{{ route('z010.transaction.receipt', ['id' => ':id']) }}`.replace(':id', JSON.parse(response.data.data).id)).then(async response => {
            AppUtility.open_window(JSON.parse(response.data.data),'emp',"{{ csrf_token() }}");
            await page_code.redirect_to(`{{ route('z010.transactions') }}`);
          }).catch(error => { console.log(`ERROR RES: ${error}`); });
        }
      }).catch( error => { console.log(error); });
    };

    // ----------------------------------------------------- SETTER ---------------
    let f_set_preview_transaction_form = async function () {
      let form_data = await f_get_transaction_form_input_fields();
      let document_attachments = '<ul>';

      $(form_data.document_attachments).each( (index, value) => {
        document_attachments = document_attachments + `<li class="text-primary"> ${value.description} </li>`;
      });
      document_attachments = document_attachments + '</ul>';

      $(`#div_modal_body_job_order_preview_${ObjectSuffix}`).html('');
      $(`#div_modal_body_job_order_preview_${ObjectSuffix}`).html(`
        <div class="row justify-content-center my-10">
          <div class="col-8 pb-5">
            <h4 class="mb-10 font-weight-bold"> Confirm your Details </h4>
            <h6 class="font-weight-bold mb-3"> Transaction Information </h6>
            <table class="w-100">
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Reference Number: </td>
                <td class="col-6 font-weight-bold"> ${form_data.transaction_number} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Reference Date: </td>
                <td class="col-6 font-weight-bold"> ${form_data.transaction_date} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Remarks: </td>
                <td class="col-6 font-weight-bold"> ${form_data.transaction_remarks} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Type: </td>
                <td class="col-6 font-weight-bold"> ${form_data.transaction_type} </td>
              </tr>
            </table>
            <div class="separator separator-dashed my-5"></div>
            <h6 class="font-weight-bold mb-3"> Document Information </h6>
            <table class="w-100">
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Document Name: </td>
                <td class="col-6 font-weight-bold"> ${form_data.document_name} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Document Type: </td>
                <td class="col-6 font-weight-bold"> ${form_data.document_type} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Date: </td>
                <td class="col-6 font-weight-bold"> ${form_data.document_date}</td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Location: </td>
                <td class="col-6 font-weight-bold"> ${form_data.document_location} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Branch: </td>
                <td class="col-6 font-weight-bold"> ${form_data.document_branch} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Attachments (${form_data.document_attachments.length}): </td>
                <td class="col-6 font-weight-bold"> ${document_attachments} </td>
              </tr>
            </table>
            <div class="separator separator-dashed my-5"></div>
            <h6 class="font-weight-bold mb-3"> Responsible </h6>
            <table class="w-100">
              <tr>
                <td class="col-6 font-weight-bold text-muted"> submitted by: </td>
                <td class="col-6 font-weight-bold"> ${form_data.submitted_by} </td>
              </tr>
              <tr>
                <td class="col-6 font-weight-bold text-muted"> Received by: </td>
                <td class="col-6 font-weight-bold"> ${form_data.received_by} </td>
              </tr>
            </table>
          </div>
        </div>
      `);
      $(`#div_modal_job_order_preview_${ObjectSuffix}`).modal('toggle');
    };

    // ----------------------------------------------------- GETTER ---------------
    let f_get_transaction_form_input_fields = async function () {
      let document_attachments = page_code.get_selected_document_attachments();
      let document_attachment_ids = [];
      $(document_attachments).each(function (index, value) { document_attachment_ids.push(value.id); });

      return {
        transaction_number: $(`#text_transaction_number_${ObjectSuffix}`).val(),
        transaction_date: $(`#text_transaction_date_${ObjectSuffix}`).val(),
        transaction_remarks: $(`#text_transaction_remarks_${ObjectSuffix}`).val(),
        transaction_type: $(`#text_transaction_type_${ObjectSuffix}`).val(),
        document_name: $(`#text_document_name_${ObjectSuffix}`).val(),
        document_type: $(`#text_document_type_${ObjectSuffix}`).val(),
        document_date: $(`#text_document_date_${ObjectSuffix}`).val(),
        document_location_id: $(`#text_document_location_${ObjectSuffix}`).val(),
        document_location: $(`#text_document_location_${ObjectSuffix}`).find(':selected').attr('location-name'),
        document_branch_code: $(`#text_document_branch_${ObjectSuffix}`).val(),
        document_branch: $(`#text_document_branch_${ObjectSuffix}`).find(':selected').attr('branch-name'),
        document_attachment_ids: document_attachment_ids,
        document_attachments: document_attachments,
        submitted_by: $(`#text_responsible_submitted_by_${ObjectSuffix}`).val(),
        received_by: $(`#text_job_order_received_by_${ObjectSuffix}`).val()
      };
    };

    return {
      init:function(pObjectSuffix){
        ObjectSuffix = pObjectSuffix;
        console.log('sss');
        page_code.initiate_page();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_preview_transaction_form_${ObjectSuffix}`).click( e => {
          c_transaction_form.validate().then( async response => {
            if(page_code.get_selected_document_attachments().length <= 0) Swal.fire({ icon: 'error', title: 'Required Feild', text: 'Select atleast one attachments.' });
            else if(response === 'Valid') f_set_preview_transaction_form();
            else Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
          });
          e.preventDefault();
        });
        $(`#button_create_transaction_form_${ObjectSuffix}`).click( e => { f_create_data_api_transaction(); });

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
        $(`#text_document_branch_${ObjectSuffix}`).on("change", async function (e) {
          await f_get_data_api_business_unit_document_attachments($(this).find(':selected').attr('bu-id')).then( async response => {
            await page_code.fill_data_table_document_attachments(JSON.parse(response.data.data).z010_document_attachments);
          }); 
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        $(`#text_transaction_date_${ObjectSuffix}`).datepicker({
          todayHighlight: true,
          autoclose: true,
          changeMonth: true,
          changeYear: true,
          todayBtn: "linked",
          clearBtn: true,
          format: 'mm/dd/yyyy',
          orientation: "bottom auto",
          startDate: null,
          endDate: moment().format('MM/DD/Y') 
        });

        $(`#text_document_date_${ObjectSuffix}`).datepicker({
          todayHighlight: true,
          autoclose: true,
          clearBtn: true,
          format: "MM yyyy",
          orientation: "bottom auto",
          startView: "months",
          minViewMode: "months"
        });

        // +++++ init select +++++++++++++++++++++++++++++++++++
        pfn_init_select2([
          {input_id: `#text_document_branch_${ObjectSuffix}`, place_holder: "Select Branch"},
          {input_id: `#text_document_location_${ObjectSuffix}`, place_holder: "Select Location"},
          {input_id: `#text_document_name_${ObjectSuffix}`, place_holder: "Select Document Name"},
          {input_id: `#text_document_type_${ObjectSuffix}`, place_holder: "Select Document Type"}
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        page_code.init_data_tables();

        // +++++ init modals +++++++++++++++++++++++++++++++++++

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await f_get_data_api_companies().then( async response => {
          let current_text = '';
          $(response.data.data).each(function( index, value ) {
            current_text = current_text + `<optgroup label="${value.business_unit.bu_code_alpha} - ${value.name}">`;
            $(value.branches).each(function( index, value2 ) {
              current_text = current_text + `
                <option value="${value2.new_bchdept_code}" bu-id="${value.business_unit.id}" branch-name="${value2.name}">
                  ${value2.new_bchdept_code} - ${value2.name}
                </option>`;
            });
            current_text = current_text + `</optgroup>`;
          });
          $(`#text_document_branch_${ObjectSuffix}`).append(current_text);
        });

        await f_get_data_api_locations().then( response => {
          $(JSON.parse(response.data.data)).each((index, value) => {
            $(`#text_document_location_${ObjectSuffix}`).append(`<option value=${value.id} location-name="${value.name}"> ${value.name} </option>`);
          });
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++

        // +++++ init validations ++++++++++++++++++++++++++++++
        await page_code.validate_create_transaction_form();
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        dt_document_attachments = $(`#table_document_attachments_${ObjectSuffix}`).DataTable({
          dom: 'Blfrtip',
          buttons: ['selectAll', 'selectNone'],
          responsive: false,
          Destroy:true,
          paging: false,
          searching: false,
          scrollX: true,
          pageLength: 50,
          lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
          columns: [
            { data: null, defaultContent: ""},
            { data: "description", title: "<b> Description </b>"}
          ],
          columnDefs: [
            { targets: [0], width: 5, searchable: false, orderable: false, className: 'select-checkbox'},
            { targets: [1], className: "text-nowrap text-left" }
          ],
          order: [[1,'asc']],
          select: {
            style: 'multi',
            selector: 'td:first-child'
          },
          language: {
            info: '',
            infoEmpty: '',
            infoFiltered: ''
          },
          drawCallback: function(settings) {
            $(settings.nTHead).hide();
          }
        });
        dt_document_attachments.columns.adjust().draw();
      },

      fill_data_table_document_attachments: async (pData, clear = true) => {
        if (clear) dt_document_attachments.search('').columns().search('').clear().draw();
        dt_document_attachments.rows.add(pData).draw(true);
      },

      get_selected_document_attachments: function(){
        let data = [], selectedRows = dt_document_attachments.rows('.selected').data();
        $.each( selectedRows, function( index, value ) { data.push(value); });
        return data;
      },

      // -------------------------------------------------------------------------------------
      // -- INIT DATES ----------------------------------------------------------------------- 
      // -------------------------------------------------------------------------------------
      init_datepicker : function (pDateId, startDate = null, endDate = null) {
        $(pDateId).datepicker({
          todayHighlight: true,
          autoclose: true,
          changeMonth: true,
          changeYear: true,
          todayBtn: "linked",
          clearBtn: true,
          format: 'mm/dd/yyyy',
          orientation: "bottom auto",
          startDate: (startDate) ? startDate.format('MM/DD/Y') : startDate,
          endDate: (endDate) ? endDate.format('MM/DD/Y') : endDate 
        });
      },

      init_datepicker_month_year : function (pDateId) {
        $(pDateId).datepicker({
          todayHighlight: true,
          autoclose: true,
          clearBtn: true,
          format: "MM yyyy",
          orientation: "bottom auto",
          startView: "months",
          minViewMode: "months"
        });
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_create_transaction_form : function(){
        c_transaction_form = FormValidation.formValidation(
          document.getElementById("transaction_create_form_{{$ObjectSuffix}}"), {
            fields: {
              text_transaction_number: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  stringLength:{
                    min: 7, max: 7,
                    message: 'Reference Number must equal to 7 characters long.'
                  },
                  regexp: {
                    regexp: /^[0-9]+$/,
                    message: 'Reference Number can only consist of numbers.'
                  }
                }
              },
              text_transaction_date: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_document_name: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_document_type: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_document_date: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_document_location: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_document_branch: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_responsible_submitted_by: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              })
            }
          }
        );
      },

      redirect_to : function (link) {
        let aHref = document.createElement("a");
        aHref.setAttribute("href", "javascript:void(0);");
        aHref.setAttribute("class", "hide");
        aHref.setAttribute("attr-href", link);
        aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
        aHref.click();
        aHref.remove();
      },
    }; // End of return
  }(); // End of var page_code = function()
</script>
<script type="text/javascript">
  page_code.init("{{ $ObjectSuffix }}");
  try{
    document.title = "{{ config('app.project_name') }} | Incoming Document Form ";
    $("#hidden_page_load").val("page_code");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
