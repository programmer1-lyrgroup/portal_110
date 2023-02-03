<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Operation Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/transactions"> Documents </a>
          </li>
          <li class="breadcrumb-item">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/transaction/store/tt001"> Incoming Form </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      @if($Transaction_New =='1')
      <a href="javascript:;" class="btn btn-light-success font-weight-bolder btn-sm mr-3" id="button_save_{{$ObjectSuffix}}">
        <i class="icon icon-md flaticon-interface-10"></i> Save
      </a>
      @endif
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="row mb-40">
      <div class="col-lg-4 col-12">
        <div class="row mb-5">
          <div class="col-12 mb-8">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_audit_transaction_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_audit_transaction_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Transaction Details </div>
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
                <div class="collapse show" id="collapse_audit_transaction_details_{{$ObjectSuffix}}" data-parent="#card_audit_transaction_details_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_transaction_rr_number_{{$ObjectSuffix}}"> RR NUMBER <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="text_transaction_rr_number_{{$ObjectSuffix}}" maxlength="7" disabled />
                        <span class="form-text text-danger" id="text_transaction_error_rr_number_{{$ObjectSuffix}}"> This field is required! </span>
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_transaction_rr_date_{{$ObjectSuffix}}"> RR DATE <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="text_transaction_rr_date_{{$ObjectSuffix}}" maxlength="10" disabled />
                        <span class="form-text text-danger" id="text_transaction_error_rr_date_{{$ObjectSuffix}}"></span>
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_transaction_submitted_by_{{$ObjectSuffix}}"> SUBMITTED BY: <small class="text-danger">*</small></label>
                        <input type="text" class="form-control" id="text_transaction_submitted_by_{{$ObjectSuffix}}" maxlength="50" disabled />
                        <span class="form-text text-danger" id="text_transaction_error_submitted_by_{{$ObjectSuffix}}"> This field is required! </span>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-12">
                        <label class="col-form-label" for="text_transaction_remarks_{{$ObjectSuffix}}"> REMARKS <small class="text-primary"> (Optional) </small></label>
                        <input type="text" class="form-control" id="text_transaction_remarks_{{$ObjectSuffix}}" maxlength="70" disabled />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_audit_branch_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_audit_branch_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Branch Details </div>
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
                <div class="collapse show" id="collapse_audit_branch_details_{{$ObjectSuffix}}" data-parent="#card_audit_branch_details_{{$ObjectSuffix}}">
                  <div class="card-body">
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_document_branch_{{$ObjectSuffix}}"> BRANCH </label>
                        <select name="text_document_branch_{{$ObjectSuffix}}" class="form-control" id="text_document_branch_{{$ObjectSuffix}}" style="width: 100%">
                          <option value="" disabled selected> --Select branch-- </option>
                        </select>
                        <span class="form-text text-danger" id="text_document_error_brach_{{$ObjectSuffix}}"> Branch Required! Select one. </span>
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_document_bussiness_unit_{{$ObjectSuffix}}"> BUSSINESS UNIT </label>
                        <input type="text" class="form-control" id="text_document_bussiness_unit_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8 col-12">
        <div class="row">
          <div class="col-12">
            <div class="card card-custom gutter-b">
              <div class="card-header border-0 py-1">
                <h3 class="card-title align-items-start flex-column">
                  <span class="card-label mt-2 font-weight-bolder text-dark"> Document Details </span>
                  <span class="text-muted mt-2 font-weight-bold font-size-sm"> 3 Doctype Selected </span>
                </h3>
              </div>
              <div class="card-body">
                <div class="form-group row mb-3">
                  <div class="col-4">
                    <label class="col-form-label" for="text_document_month_year_{{$ObjectSuffix}}"> DOCUMENT DATE </label>
                    <input type="text" class="form-control" id="text_document_month_year_{{$ObjectSuffix}}" maxlength="14" disabled />
                    <span class="form-text text-danger" id="text_document_error_month_year_{{$ObjectSuffix}}"> Feild Required! Select one. </span>
                  </div>
                  <div class="col-8">
                    <label class="col-form-label" for="text_document_location_{{$ObjectSuffix}}"> LOCATION </label>
                    <select name="text_document_location_{{$ObjectSuffix}}" class="form-control" id="text_document_location_{{$ObjectSuffix}}" style="width: 100%">
                      <option value="" disabled selected> --Select branch-- </option>
                    </select>
                    <span class="form-text text-danger" id="text_document_error_location_{{$ObjectSuffix}}"> Location Required! Select one. </span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <label class="col-form-label"> DOCUMENT TYPES </label>
                  </div>
                  <div class="col-12">
                    <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_document_types_{{$ObjectSuffix}}" style="width:100%">
                    </table>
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
  var incoming_CRU = function(){
    let ObjectSuffix, CSRF_token;
    let dt_document_types;

    let enable_form = async function ( disable = false ) {
      $("#text_transaction_rr_number_" + ObjectSuffix ).prop('disabled', disable);
      $("#text_transaction_rr_date_" + ObjectSuffix ).prop('disabled', disable).prop('readonly', !disable);
      $("#text_transaction_submitted_by_" + ObjectSuffix).prop('disabled', disable);
      $("#text_transaction_remarks_" + ObjectSuffix ).prop('disabled', disable);
      $(`#text_document_branch_${ObjectSuffix}` ).prop('disabled', disable);
      $("#text_document_bussiness_unit_" + ObjectSuffix ).prop('disabled', !disable);
      $("#text_document_month_year_" + ObjectSuffix ).prop('disabled', disable).prop('readonly', !disable);
      $("#text_document_location_" + ObjectSuffix ).prop('disabled', disable);
    };

    let set_form_data = async function () {
      let list_of_inputs = [
        { name: "#text_transaction_rr_number_", error_message: "#text_transaction_error_rr_number_", text: null },
        { name: "#text_transaction_rr_date_", error_message: "#text_transaction_error_rr_date_", text: null },
        { name: "#text_transaction_submitted_by_", error_message: "#text_transaction_error_submitted_by_", text: null },
        { name: "#text_transaction_remarks_", error_message: null, text: null },
        { name: "#text_document_bussiness_unit_", error_message: null, text: null },
        { name: "#text_document_month_year_", error_message: "#text_document_error_month_year_", text: null },
        { name: "#text_document_location_", error_message: "#text_document_error_location_", text: null }
      ];

      $.each( list_of_inputs, function( key, value ) {
        $(value.name + ObjectSuffix).removeClass('is-invalid').val(value.text).maxlength({
          placement: 'bottom-left',
          warningClass: "label label-success label-rounded label-inline",
          limitReachedClass: "label label-warning label-rounded label-inline"
        });
        if (value.error_message) $(value.error_message + ObjectSuffix).hide();
      });

      $(`#text_document_branch_${ObjectSuffix}`).removeClass('is-invalid').val('');
      $("#text_document_error_brach_" + ObjectSuffix).hide();
      
      await get_data_api_companies().then( async response => {
        let current_text = '';
        $(response.data.data).each(function( index, value ) {
          current_text = current_text + `<optgroup label="${value.business_unit.bu_code_alpha} - ${value.name}">`;
          $(value.branches).each(function( index, value2 ) {
            current_text = current_text + `
              <option value="${value2.new_bchdept_code}" data-descr="${value.business_unit.name}" bu-id="${value.business_unit.id}" branch-id="${value2.id}">
                ${value2.new_bchdept_code} - ${value2.name}
              </option>`;
          });
          current_text = current_text + `</optgroup>`;
        });
        $(`#text_document_branch_${ObjectSuffix}`).append(current_text);
      });

      await get_data_api_location().then( async response => {
        let current_text = '';
        $(response.data.data).each(function( index, value ) {
          let active = (!value.active) ? 'disabled' : null;
          current_text = current_text + `<option value="${value.id}" ${active} location-name="${value.name}"> ${value.name} </option>`;
        });
        $(`#text_document_location_${ObjectSuffix}`).append(current_text);
      });
      
    };

    let get_form_data = async function () {
      let branch = await get_branch($(`#text_document_branch_${ObjectSuffix}`).find(':selected').attr('branch-id'));
      return {
        rr_number: $(`#text_transaction_rr_number_${ObjectSuffix}` ).val(),
        rr_date: $(`#text_transaction_rr_date_${ObjectSuffix}` ).val(),
        submitted_by: $(`#text_transaction_submitted_by_${ObjectSuffix}`).val(),
        remarks: $(`#text_transaction_remarks_${ObjectSuffix}` ).val(),
        branch: branch.data.data,
        branch_code: branch.data.data.new_bchdept_code,
        month_year: $(`#text_document_month_year_${ObjectSuffix}` ).val(),
        location: $(`#text_document_location_${ObjectSuffix}`).val(),
        location_name:$(`#text_document_location_${ObjectSuffix}`).find(':selected').attr('location-name'),
        document_types: incoming_CRU.get_selected_document_types()
      };
    };

    let pfn_init_select2 = function (data = []) {
      $(data).each(function( index, value ) {
        $(value.input_id).select2({
          placeholder: value.place_holder,
          allowClear: true,
          dropdownAutoWidth : true,
          maximumSelectionLength: 20,
          matcher: modelSelectMatcher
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

    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_companies = async function () {
      return await pfn_api(`{{ route('z005.companies') }}`).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let get_data_api_location = async function () {
      return await pfn_api(`{{ route('z010.locations') }}`).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let get_business_unit = async function (id) {      
      return await pfn_api("{{ route('z005.business_unit.show') }}", { id: id }).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let get_branch = async function (id) {      
      return await pfn_api("{{ route('z005.branch.show') }}", { id: id }).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        incoming_CRU.initiate_page();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_save_${ObjectSuffix}`).on("click",function() {
          if (incoming_CRU.validate_data_for_transaction()) incoming_CRU.save_CreateRU_data();
          else Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong!' });
        });

        $(`#button_add_location_${ObjectSuffix}`).on("click",function() {
          if (incoming_CRU.validate_data_for_transaction()) incoming_CRU.save_CreateRU_data();
          else Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong!' });
        });

        // const { value: ipAddress } = await Swal.fire({
        //   title: 'Enter your IP address',
        //   input: 'text',
        //   inputLabel: 'Your IP address',
        //   inputValue: inputValue,
        //   showCancelButton: true,
        //   inputValidator: (value) => {
        //     if (!value) {
        //       return 'You need to write something!'
        //     }
        //   }
        // })

        // if (ipAddress) {
        //   Swal.fire(`Your IP address is ${ipAddress}`)
        // }

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
        $(`#text_document_branch_${ObjectSuffix}`).on("change", async function(e){
          $("#text_document_bussiness_unit_" + ObjectSuffix).val($(this).find(':selected').attr('data-descr'));
          await get_business_unit($(this).find(':selected').attr('bu-id')).then( async response => {
            console.log(response.data.data);
            let doctypes = [];
            await $.each(response.data.data.doctypes, function( index, value ) {
              doctypes.push({
                description: value.Description,
                code: value.LibCode,
                comment: null
              });
            });
            await incoming_CRU.f
            incoming_CRU.fill_data_table_document_types(doctypes);
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        incoming_CRU.init_datepicker("#text_transaction_rr_date_" + ObjectSuffix, null, moment());
        incoming_CRU.init_datepicker_month_year("#text_document_month_year_" + ObjectSuffix);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        pfn_init_select2([
          {input_id: `#text_document_type_${ObjectSuffix}`, place_holder: "Select Document Type"},
          {input_id: `#text_document_branch_${ObjectSuffix}`, place_holder: "Select Branch"},
          {input_id: `#text_document_location_${ObjectSuffix}`, place_holder: "Select Location"}
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        incoming_CRU.init_data_table_document_types();

        // +++++ init tables +++++++++++++++++++++++++++++++++++

        // +++++ init modals +++++++++++++++++++++++++++++++++++

        // +++++ Set Default value +++++++++++++++++++++++++++++
        enable_form().then( () => { set_form_data(); });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++

        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- INIT DATA TABLES -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_document_types: async function () {
        let table_name = `#table_document_types_${ObjectSuffix}`;
        dt_document_types = $(table_name).DataTable({
          dom: 'Blfrtip',
          buttons: ['selectAll', 'selectNone'],
          responsive: true,
          Destroy: true,
          paging: false,
          searching: false,
          lengthMenu: [[-1], ["All"]],
          order: [[1,'asc']],
          columns:[
            { data: null, defaultContent: "" },
            { data: "description", title: "<b> DOCUMENT TYPE </b>"},
            { data: "comment", title: "<b> COMMENT </b>"},
            { data: "code", title: "<b> CODE </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 10, searchable: false, orderable: false,
              className: 'select-checkbox'
            },
            { targets: [1], width: 300, searchable: true, orderable: true,
              className: "text-nowrap align-baseline text-left"
            },
            { targets: [2], searchable: true, orderable: false,
              className: "text-nowrap align-baseline text-left",
              render : function (data, type, row, meta) {
                let text, title, text_color; 
                if (data) {
                  text = data;
                  title = "Click to Update Comment";
                  text_color = "text-dark";
                } else {
                  text = "Add Comment";
                  title = "Click to Create Comment";
                  text_color = "text-primary";
                }
                return `<button type="button" id="comment_form" class="btn btn-link ${text_color} py-0" title="${title}">${text}</buttton>`;
              }
            },
            { targets: [3], searchable: false, orderable: false, visible: false }
          ],
          select: {
            style: 'multi',
            selector: 'td:first-child'
          }
        });
        dt_document_types.columns.adjust().draw();

        $(`${table_name} tbody`).on( 'click', "button#comment_form", async function () {
          let setRow = $(this).parents('tr')[0];
          let setData = dt_document_types.row(setRow).data();

          await Swal.fire({
            title: 'ADD COMMENT',
            input: 'textarea',
            inputValue: setData.comment,
            inputPlaceholder: 'Type your comment here...',
            showCancelButton: false
          }).then( response => {
            dt_document_types.row(setRow).data({description: setData.description, code: setData.code, comment: (response.value)? response.value:null}).draw();
          });
        });
      },

      fill_data_table_document_types:function(pData){
        dt_document_types.search('').columns().search('').clear().draw();
        dt_document_types.rows.add(pData).draw(true);
      },

      get_selected_document_types: function(){
        let data = [], selectedIds = dt_document_types.rows('.selected').data();
        $.each( selectedIds, function( index, value ) { data.push(value); });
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
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal : function (pModalId) {
        $(pModalId).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
      },

      // -------------------------------------------------------------------------------------
      // -- FOR API --------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_document_types : async function () {
        let data = [];
        await axios("{{url('/')}}/audit/archive/library/documentTypes", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          }
        }).then(response => {
          $.each(response.data.data, function( index, value ) {
            data.push({
              description: value.Description,
              code: value.LibCode,
              comment: null
            });
          });
        }).catch(error => { console.log(`ERROR RES: ${error}`); });
        return data;
      },

      save_CreateRU_data: async function () {
        let transaction_data = await get_form_data();
        let html_document_types = "";

        $.each( transaction_data.document_types, function( key, value ) {
          html_document_types = html_document_types + `
            <tr>
              <td style="width: 3%; font-size: 11px;"> ${key + 1} </td>
              <td style="width: 55%; font-size: 11px;"> ${value.description} </td>
              <td style="width: 42%; font-size: 11px;"> ${value.comment} </td>
            </tr>  
          `;
        });

        Swal.fire({
          title: 'PLEASE CHECK YOUR TRANSACTION',
          html: `
            <div>
              <table border="1" style="width: 100%; padding-top: 55px; font-family: verdana,arial,sans-serif;" class="text-left">
                <tr>
                  <td style="width: 15%;"> </td>
                  <td style="width: 50%;"> </td>
                  <td style="width: 15%; font-size: 11px; padding-left: 15px;"> ARR: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
                    ${moment(transaction_data.rr_number).format('MM/DD/Y')}
                  </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> DOCUMENT NAME: </td>
                  <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase; text-alignment: left"> MONTHLY BRANCH DOCUMENT </td>
                  <td style="width: 15%; font-size: 11px; padding-left: 15px;"> DEPARTMENT: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> DOCUMENT ARCHIVE </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> BU CODE: </td>
                  <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> 
                    [${transaction_data.branch.company.business_unit.bu_code_alpha}] ${transaction_data.branch.company.business_unit.name}
                  </td>
                  <td style="width: 15%; font-size: 11px; padding-left: 15px;"> PREPARED BY: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
                    {{ Auth::user()->name }}
                  </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> COMPANY CODE: </td>
                  <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
                    [${transaction_data.branch.company.code}] ${transaction_data.branch.company.name}
                  </td>
                  <td style="width: 15%; font-size: 11px; padding-left: 15px;"> RECEIVED FROM: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> ${transaction_data.submitted_by} </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> STORE CODE: </td>
                  <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;">
                    [${transaction_data.branch.new_bchdept_code}] ${transaction_data.branch.name}
                  </td>
                  <td style="width6: 15%; font-size: 11px; padding-left: 15px;"> DATE RECEIVED: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> ${ moment().format("MMMM DD, YYYY") } </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> LOCATION: </td>
                  <td style="width: 50%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> ${ transaction_data.location_name} </td>
                  <td style="width: 15%; font-size: 11px; padding-left: 15px;"> DOCUMENT DATE: </td>
                  <td style="width: 20%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;"> ${moment(transaction_data.month_year).format("MM-YYYY")} </td>
                </tr>
                <tr>
                  <td style="width: 15%; font-size: 11px;"> REMARKS: </td>
                  <td style="width: 85%; font-size: 11px; border-bottom: 1px solid black; text-transform: uppercase;" colspan="3"> ${transaction_data.remarks} </td>
                </tr>  
              </table>
              <table border="1" style="width: 100%; margin-top: 30px;">
                <tr>
                  <th> NO. </th>
                  <th> DOCUMENT TYPE </th>
                  <th> REMARKS </th>
                </tr>
                ${html_document_types}
              </table>
            </div>
          `,  
          heightAuto: true,
          showDenyButton: true,
          showCancelButton: false,
          confirmButtonText: 'Yes, Save it!',
          denyButtonText: `Cancel`,
          width: '70%'
        }).then( async result => {
          if (result.isConfirmed) {
            await pfn_api(`{{url('/')}}/audit/archive/transaction/store/tt001`, {
              rr_number: transaction_data.rr_number,
              rr_date: moment(transaction_data.rr_date).format('MM-DD-Y'),
              submitted_by: transaction_data.submitted_by,
              remarks: transaction_data.remarks,
              branch_code: transaction_data.branch_code,
              month_year: moment(transaction_data.month_year).format('MM-DD-Y'),
              location: transaction_data.location,
              document_types: transaction_data.document_types, 
            }).then( async response => {
              await pfn_api(`{{url('/')}}/audit/archive/transaction/receipt`, { 
                transaction_id: response.data.data.transaction_id
              }).then(response => {
                AppUtility.open_window(response.data.data,'emp',CSRF_token);
              }).catch(error => { console.log(`ERROR RES: ${error}`); });
              incoming_CRU.redirect_to('transactions');
            }).catch( error => { console.log(`ERROR RES: ${error}`); });
          } else if (result.isDenied) {
            Swal.fire('Transaction NOT saved!', '', 'info');
          }
        });
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_data_for_transaction:function(){
        let rr_number = $("#text_transaction_rr_number_" + ObjectSuffix).val();
        let rr_date = $("#text_transaction_rr_date_" + ObjectSuffix).val();
        let branch_code = $(`#text_document_branch_${ObjectSuffix}`).val();
        let remarks = $("#text_transaction_remarks_" + ObjectSuffix).val();
        let submitted_by = $("#text_transaction_submitted_by_" + ObjectSuffix).val();
        let group_location = $("#text_document_location_" + ObjectSuffix).val();
        let group_month_year = $("#text_document_month_year_" + ObjectSuffix).val();

        let doctype = incoming_CRU.get_selected_document_types();

        if (rr_number && rr_date && branch_code && group_location && group_month_year && submitted_by && doctype.length > 0) return true;
        if (rr_number) {
          $("#text_transaction_rr_number_" + ObjectSuffix).removeClass('is-invalid');
          $("#text_transaction_error_rr_number_" + ObjectSuffix).hide();
        } else {
          $("#text_transaction_rr_number_" + ObjectSuffix).addClass('is-invalid');
          $("#text_transaction_error_rr_number_" + ObjectSuffix).show();
        }
        if (rr_date) {
          if (moment(rr_date).isBetween(moment().subtract(5, 'days').format('YYYY-MM-DD'), moment().add(1,'day').format('YYYY-MM-DD'))) {
            $("#text_transaction_rr_date_" + ObjectSuffix).removeClass('is-invalid');
            $("#text_transaction_error_rr_date_" + ObjectSuffix).hide();
          } else {
            $("#text_transaction_rr_date_" + ObjectSuffix).addClass('is-invalid');
            $("#text_transaction_error_rr_date_" + ObjectSuffix).show();
            $("#text_transaction_error_rr_date_" + ObjectSuffix).text('Invalid Date!');
          }
        } else {
          $("#text_transaction_rr_date_" + ObjectSuffix).addClass('is-invalid');
          $("#text_transaction_error_rr_date_" + ObjectSuffix).show();
          $("#text_transaction_error_rr_date_" + ObjectSuffix).text('This field is required!');
        }
        if (branch_code) {
          $(`#text_document_branch_${ObjectSuffix}`).removeClass('is-invalid');
          $("#text_document_error_brach_" + ObjectSuffix).hide();
        } else {
          $(`#text_document_branch_${ObjectSuffix}`).addClass('is-invalid');
          $("#text_document_error_brach_" + ObjectSuffix).show();
        }
        if (group_location) {
          $("#text_document_location_" + ObjectSuffix).removeClass('is-invalid');
          $("#text_document_error_location_" + ObjectSuffix).hide();
        } else {
          $("#text_document_location_" + ObjectSuffix).addClass('is-invalid');
          $("#text_document_error_location_" + ObjectSuffix).show();
        }
        if (group_month_year) {
          $("#text_document_month_year_" + ObjectSuffix).removeClass('is-invalid');
          $("#text_document_error_month_year_" + ObjectSuffix).hide();
        } else {
          $("#text_document_month_year_" + ObjectSuffix).addClass('is-invalid');
          $("#text_document_error_month_year_" + ObjectSuffix).show();
        }
        if (submitted_by) {
          $("#text_transaction_submitted_by_" + ObjectSuffix).removeClass('is-invalid');
          $("#text_transaction_error_submitted_by_" + ObjectSuffix).hide();
        } else {
          $("#text_transaction_submitted_by_" + ObjectSuffix).addClass('is-invalid');
          $("#text_transaction_error_submitted_by_" + ObjectSuffix).show();
        }
        if (doctype.length <= 0) {
          $("#table_document_types_" + ObjectSuffix).addClass('border border-danger');
        } else {
          $("#table_document_types_" + ObjectSuffix).removeClass('border border-danger');
        }

        return false;
      },

      redirect_to : function (link) {
        let aHref = document.createElement("a");
        aHref.setAttribute("href", "javascript:void(0);");
        aHref.setAttribute("class", "hide");
        aHref.setAttribute("attr-href", "{{url('/')}}/audit/archive/"+link);
        aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
        aHref.click();
        aHref.remove();
      },
    }; // End of return
  }(); // End of var incoming_CRU = function()
</script>
<script type="text/javascript">
  incoming_CRU.init("{{ $ObjectSuffix }}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Incoming Document Form ";
    $("#hidden_page_load").val("incoming_CRU");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
