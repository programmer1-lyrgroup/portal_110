<style type="text/css">
  body {background-color: powderblue;}
</style>

<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Head Office Archive Documents </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/documents"> Summary </a>
          </li>
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store"> Entry </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <button class="btn btn-light-danger font-weight-bolder btn-sm mr-3" id="button_header_discard_{{$ObjectSuffix}}">
        <i class="icon icon-md flaticon-delete-2"></i> Discard Form
      </button>
      <button href="javascript:;" class="btn btn-light-success font-weight-bolder btn-sm mr-3" id="save_form_validate_{{$ObjectSuffix}}">
        <i class="icon icon-md flaticon-interface-1"></i> Save Document
      </button>
      <button href="javascript:;" class="btn btn-light-success font-weight-bolder btn-sm mr-3" id="update_form_{{$ObjectSuffix}}">
        <i class="icon icon-md flaticon-interface-1"></i> Update Document
      </button>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container pb-40">
    <form class="form" id="form_new_document_{{$ObjectSuffix}}">
      <div class="row d-flex justify-content-center">
        <div class="col-8 mb-7">
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionFileForm_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseFileForm_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> File Information </div>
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
              <div class="collapse show" id="collapseFileForm_{{$ObjectSuffix}}" data-parent="#accordionFileForm_{{$ObjectSuffix}}">
                <div class="card-body">
                  <div class="form-group row mb-1">
                    <div class="col-12">
                      <label class="col-form-label" for="text_subject_{{$ObjectSuffix}}"> SUBJECT <span style="color:red;"> *</span></label>
                      <input type="text" name="text_subject_{{$ObjectSuffix}}" class="form-control" maxlength="120" id="text_subject_{{$ObjectSuffix}}"/>
                    </div>
                    <div class="col-12">
                      <label class="col-form-label" for="text_branch_{{$ObjectSuffix}}"> SOURCE OF DOCUMENT <span style="color:red;"> *</span></label>
                      <select name="text_branch_{{$ObjectSuffix}}" class="form-control" id="text_branch_{{$ObjectSuffix}}">
                        <option value="" disabled selected> --Select branch-- </option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group row mb-1">
                        <div class="col-12">
                          <label class="col-form-label" for="text_reference_number_{{$ObjectSuffix}}"> REFERENCE NUMBER <span style="color:red;"> *</span></label>
                          <input type="text" name="text_reference_number_{{$ObjectSuffix}}" class="form-control" id="text_reference_number_{{$ObjectSuffix}}" maxlength="30" />
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_memo_date_{{$ObjectSuffix}}"> REFERENCE DATE <span style="color:red;"> *</span></label>
                          <input type="text" name="text_memo_date_{{$ObjectSuffix}}" class="form-control" placeholder="Month/Day/Year" id="text_memo_date_{{$ObjectSuffix}}" readonly/>
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_date_effectivity_{{$ObjectSuffix}}"> DATE EFFECTIVITY <span style="color:red;"> *</span></label>
                          <input type="text" name="text_date_effectivity_{{$ObjectSuffix}}" class="form-control" placeholder="Month/Day/Year" id="text_date_effectivity_{{$ObjectSuffix}}" readonly/>
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_date_expiration_{{$ObjectSuffix}}"> DATE EXPIRATION <span style="color:red;"> *</span></label>
                          <input type="text" name="text_date_expiration_{{$ObjectSuffix}}" class="form-control" placeholder="Month/Day/Year" id="text_date_expiration_{{$ObjectSuffix}}" readonly />
                          <div class="col-12 col-form-label mb-0 py-1">
                            <div class="checkbox-inline">
                              <label class="checkbox checkbox-success">
                              <input type="checkbox" name="text_checkbox_date_expiration_{{$ObjectSuffix}}" id="text_checkbox_date_expiration_{{$ObjectSuffix}}" />
                              <span></span> No expiration date. </label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group row mb-1">
                        <div class="col-12">
                          <label class="col-form-label" for="text_reference_source_{{$ObjectSuffix}}"> REFERENCE SOURCE <span style="color:red;"> *</span></label>
                          <select name="text_reference_source_{{$ObjectSuffix}}" class="form-control" id="text_reference_source_{{$ObjectSuffix}}">
                            <option value="" disabled selected> --Select branch-- </option>
                          </select>
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_category_{{$ObjectSuffix}}"> CATEGORY <span style="color:red;"> *</span></label>
                          <select name="text_category_{{$ObjectSuffix}}" class="form-control select2-container input-lg step2-select" id="text_category_{{$ObjectSuffix}}">
                            <option value="" disabled selected> --Select branch-- </option>
                          </select>
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_file_visibility_{{$ObjectSuffix}}"> FILE VISIBILITY <span style="color:red;"> *</span></label>
                          <select name="text_file_visibility_{{$ObjectSuffix}}" class="form-control" id="text_file_visibility_{{$ObjectSuffix}}">
                            <option value="" disabled selected> --Select Visibility-- </option>
                            <option> PUBLIC </option>
                            <option> PRIVATE </option>
                          </select>
                        </div>
                        <div class="col-12">
                          <label class="col-form-label" for="text_location_{{$ObjectSuffix}}"> LOCATION <span style="color:red;"> *</span></label>
                          <select name="text_location_{{$ObjectSuffix}}" class="form-control" id="text_location_{{$ObjectSuffix}}">
                            <option value="" disabled selected> --Select location-- </option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-8">
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionReceivingReceiptForm_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseReceivingReceiptForm_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Receiving Reciept Form </div>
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
              <div class="collapse show" id="collapseReceivingReceiptForm_{{$ObjectSuffix}}" data-parent="#accordionReceivingReceiptForm_{{$ObjectSuffix}}">
                <div class="card-body">
                  <div class="form-group row mb-1">
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_control_number_{{$ObjectSuffix}}"> CONTROL NUMBER <span style="color:red;"> *</span></label>
                      <input type="text" name="text_control_number_{{$ObjectSuffix}}" class="form-control" id="text_control_number_{{$ObjectSuffix}}" maxlength="15" />
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_control_number_{{$ObjectSuffix}}"> ARCHIVE NUMBER </label>
                      <input type="text" value="< AUTO >" class="form-control" id="text_control_number_{{$ObjectSuffix}}" disabled />
                    </div>
                  </div>
                  <div class="form-group row mb-1">
                    <div class="col-12">
                      <label class="col-form-label" for="text_submitted_by_{{$ObjectSuffix}}"> SUBMITTED BY <span style="color:red;"> *</span></label>
                      <input type="text" name="text_submitted_by_{{$ObjectSuffix}}" class="form-control" maxlength="80" id="text_submitted_by_{{$ObjectSuffix}}"/>
                    </div>
                    <div class="col-12">
                      <label class="col-form-label" for="text_remarks_{{$ObjectSuffix}}"> REMARKS </label>
                      <textarea name="text_remarks_{{$ObjectSuffix}}" class="form-control" id="text_remarks_{{$ObjectSuffix}}" maxlength="191" rows="5"></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Transaction Detials -->
<div class="modal fade" id="div_modal_preview_form_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-body p-10">
        <table style="width: 100%; padding-top: 55px; font-family: verdana,arial,sans-serif;">
          <tr>
            <td colspan="2" style="width: 50%;"></td>
            <td style="width: 15%; padding-left: 5px;"> DEPARTMENT: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;"> FILE ARCHIVE </td>
          </tr>
          <tr>
            <td style="width: 15%;"> CONTROL NUMBER: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_control_number_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> ARCHIVE NUMBER: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;"> <-- AUTO --> </td>
          </tr>
          <tr>
            <td style="width: 15%;"> SUBJECT: </td>
            <td colspan="3" style="width: 85%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_subject_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> REFERENCE NUMBER: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_reference_number_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> REFERENCE SOURCE: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_reference_source_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> REFERENCE DATE: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_reference_date_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> CATEGORY: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_category_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> DATE EFFECTIVIVITY: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_date_effectivity_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> FILE VISIBILITY: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_file_visibility_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> DATE EXPIRATION: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_date_expiration_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> LOCATION: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_location_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> SUBMITTED BY: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_submitted_by_{{$ObjectSuffix}}"></td>
            <td style="width: 15%; padding-left: 5px;"> REMARKS: </td>
            <td style="width: 35%; border-bottom: 1px solid black; text-transform: uppercase;" id="preview_remarks_{{$ObjectSuffix}}"></td>
          </tr>
          <tr>
            <td style="width: 15%;"> SOURCE OF FILE: </td>
            <td style="width: 85%; border-bottom: 1px solid black; text-transform: uppercase;" colspan="3" id="preview_source_of_file_{{$ObjectSuffix}}"></td>
          </tr>
        </table>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="save_form_{{$ObjectSuffix}}"><i class="fas fa-print"></i> Save </button>
        <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Cancel </button>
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
    let CSRF_token;

    let document_entry_form;

    let entry_control_number;
    let entry_file_visibility;
    let entry_category;
    let entry_branch;
    let entry_reference_source;
    let entry_reference_number;
    let entry_location;
    let entry_memo_date;
    let entry_subject;
    let entry_date_effectivity;
    let entry_date_expiration;
    let entry_remarks;
    let entry_submitted_by;
    
    let document_id; // for update

    let pfn_init_select2 = function (data = []) {
      jQuery(data).each(function( index, value ) {
        jQuery(value.input_id).select2({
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

    let pfn_init_modal = async (data = []) => {
      await $(data).each(function( index, value ) {
        $(value.modal_id).modal({ backdrop:"static", keyboard:true, focus:true, show:false });
      });
    };

    let pfn_init_datepicker = async function (pDateId, startDate = null, endDate = null) {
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
    };

    let pfn_data_table = async (table_name, columns, columnDefs) => {
      return $(table_name).DataTable({
        dom: 'Blfrtip',
        buttons: ['selectAll', 'selectNone'],
        responsive: false,
        Destroy:true,
        paging: false,
        searching: false,
        scrollX: true,
        pageLength: 50,
        lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
        order: [[1,'asc']],
        columns: columns,
        columnDefs: columnDefs,
        select: {
          style: 'multi',
          selector: 'td:first-child'
        }
      });
    };

    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_companies = async function () {
      return await pfn_api(`{{ route('z005.companies') }}`).catch(error => { console.log(error); });
    };
    
    let get_data_api_document_categories = async function () {
      return await pfn_api(`{{ url('/portal-gql-api/public/LYRApiGQL@2022') }}`, {
        query: `query{ HO_Archive_Category_Main { code category Categories { code cat_item_code cat_item_name } } }`
      }).catch(error => { console.log(error); });
    };

    let get_data_api_document_locations = async function () {
      return await pfn_api(`{{ url('/portal-gql-api/public/LYRApiGQL@2022') }}`, {
        query: `query { File_Location_Lists { id location } }`
      }).catch( error => { console.log(`ERROR RES ${error}`); });
    };

    let get_data_api_reference_sources = async function () {
      return await pfn_api(`{{ url('/portal-gql-api/public/LYRApiGQL@2022') }}`, {
        query: `query { HO_Archive_Libraries (GroupNo: 0) { LibCode, Description } }`
      }).catch( error => { console.log(`ERROR RES ${error}`); });
    };

    let get_data_form = async function () {
      return {
        control_number: $(`#text_control_number_${ObjectSuffix}`).val(),
        file_visibility: $(`#text_file_visibility_${ObjectSuffix}`).val(),
        category: $(`#text_category_${ObjectSuffix}`).val(),
        reference_source: $(`#text_reference_source_${ObjectSuffix}`).val(),
        reference_number: $(`#text_reference_number_${ObjectSuffix}`).val(),
        branch: $(`#text_branch_${ObjectSuffix}`).val(),
        location: $(`#text_location_${ObjectSuffix} option:selected`).text(),
        location_id: $(`#text_location_${ObjectSuffix}`).val(),
        memo_date: $(`#text_memo_date_${ObjectSuffix}`).val(),
        subject: $(`#text_subject_${ObjectSuffix}`).val(),
        date_effectivity: $(`#text_date_effectivity_${ObjectSuffix}`).val(),
        date_expiration: (($(`#text_date_expiration_${ObjectSuffix}`).val())?`"${moment($(`#text_date_expiration_${ObjectSuffix}`).val()).format('Y-MM-DD')}"`:null),
        remarks: $(`#text_remarks_${ObjectSuffix}`).val(),
        submitted_by: $(`#text_submitted_by_${ObjectSuffix}`).val()
      };
    };

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    return{
      init: async function(pObjectSuffix,pCSRF_token,pDocument_id){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        document_id = pDocument_id;

        await page_code.initiate_page();

        if (!(!document_id || !document_id.trim())) {
          page_code.get_data_document_details(document_id);
          $(`#update_form_${ObjectSuffix}`).prop('disabled', false).show();
        } else {
          $(`#save_form_validate_${ObjectSuffix}`).prop('disabled', false).show();
        }
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#save_form_validate_${ObjectSuffix}`).click(function(e){
          document_entry_form.validate().then(async function (response) {
            if(response === 'Valid') {
              // show preview
              let data_form = await get_data_form();
              $(`#div_modal_preview_form_${ObjectSuffix}`).modal('toggle');
              $(`#preview_control_number_${ObjectSuffix}`).html(data_form.control_number);
              $(`#preview_subject_${ObjectSuffix}`).html(data_form.subject);
              $(`#preview_reference_number_${ObjectSuffix}`).html(data_form.reference_number);
              $(`#preview_reference_source_${ObjectSuffix}`).html(data_form.reference_source);
              $(`#preview_reference_date_${ObjectSuffix}`).html(data_form.memo_date);
              $(`#preview_category_${ObjectSuffix}`).html(data_form.category);
              $(`#preview_date_effectivity_${ObjectSuffix}`).html(data_form.date_effectivity);
              $(`#preview_file_visibility_${ObjectSuffix}`).html(data_form.file_visibility);
              $(`#preview_date_expiration_${ObjectSuffix}`).html(data_form.date_expiration);
              $(`#preview_location_${ObjectSuffix}`).html(data_form.location);
              $(`#preview_submitted_by_${ObjectSuffix}`).html(data_form.submitted_by);
              $(`#preview_remarks_${ObjectSuffix}`).html(data_form.remarks);
              $(`#preview_source_of_file_${ObjectSuffix}`).html(data_form.branch);
            } else Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
          });
        });

        $(`#save_form_${ObjectSuffix}`).click(async function(e){
          $(`#div_modal_preview_form_${ObjectSuffix}`).modal('hide');
          await page_code.disable_form();
          await page_code.save_CreateRU_data(await get_data_form());
        });

        $("#button_header_discard_{{$ObjectSuffix}}").click( async function (e) {
          Swal.fire({
            title: 'Do you want to exit with unsave form?',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: 'Cancel',
            denyButtonText: `Exit`,
          }).then((result) => {
            if (result.isDenied) {
              page_code.redirect_to("/documents");
            }
          })
        });

        $("#update_form_{{$ObjectSuffix}}").click(function(e){
          document_entry_form.validate().then( function (response) {
            if(response === 'Valid') {
              page_code.update_CreateRU_data().then( function () {
                page_code.disable_form();
              });
            } else {
              Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
            }
          });
        });

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
        $("#text_checkbox_date_expiration_" + ObjectSuffix).on("change", function(e){
          if($('#text_checkbox_date_expiration_{{$ObjectSuffix}}').is(":checked")) {
            $("#text_date_expiration_" + ObjectSuffix).val(null).prop('readonly', false).prop('disabled', true );
          } else {
            $("#text_date_expiration_" + ObjectSuffix).prop('readonly', true).prop('disabled', false );
          }
        });
      }, // End of init:function()

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        await page_code.hide_hearder_buttons();

        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        await pfn_init_datepicker(`#text_memo_date_${ObjectSuffix}`, null, moment());
        await pfn_init_datepicker(`#text_date_effectivity_${ObjectSuffix}`, null, moment());
        await pfn_init_datepicker(`#text_date_expiration_${ObjectSuffix}`, null, null);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([
          {input_id: `#text_file_visibility_${ObjectSuffix}`, place_holder: "Select Visibility"},
          {input_id: `#text_category_${ObjectSuffix}`, place_holder: "Select Category"},
          {input_id: `#text_branch_${ObjectSuffix}`, place_holder: "Select Category"},
          {input_id: `#text_reference_source_${ObjectSuffix}`, place_holder: "Select Reference Source"},
          {input_id: `#text_location_${ObjectSuffix}`, place_holder: "Select Location"}
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++

        // +++++ init modals +++++++++++++++++++++++++++++++++++
        await pfn_init_modal([
          { modal_id: `#div_modal_preview_form_${ObjectSuffix}`}
        ]);

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await get_data_api_companies().then( async response => {
          let current_text = '';
          $(response.data.data).each(function( index, value ) {
            current_text = current_text + `<optgroup label="${value.business_unit.bu_code_alpha} - ${value.name}">`;
            $(value.branches).each(function( index, value2 ) {
              current_text = current_text + `<option value="${value2.new_bchdept_code}"> ${value2.new_bchdept_code} - ${value2.name} </option>`;
            });
            current_text = current_text + `</optgroup>`;
          });
          $(`#text_branch_${ObjectSuffix}`).append(current_text);
        });

        await get_data_api_document_categories().then( response => {
          if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          else {
            let current_text = "";
            $(response.data.data.HO_Archive_Category_Main).each(function( index, value ) {
              current_text = current_text + `<optgroup label="${value.category}">`;
              $(value.Categories).each(function( index2, value2 ) {
                current_text = current_text + `<option value="${value2.cat_item_code}"> ${value2.cat_item_name} </option>`;
              });
              current_text = current_text + `</optgroup>`;
            });
            $(`#text_category_${ObjectSuffix}`).append(current_text);
          }
        });

        await axios(`{{ route('z011.locations') }}`, {
          method: "post",
          headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` }
        }).then( response => {
          console.log('response');
          console.log(response.data.data);
          $(response.data.data).each(function( index, value ) {
            $(`#text_location_${ObjectSuffix}`).append(`<option value="${value.id}"> ${value.name} </option>`); 
          })
        }).catch( error => { console.log(`ERROR RES ${error}`); });

        await get_data_api_reference_sources().then(response => {
          if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          else {
            $(response.data.data.HO_Archive_Libraries).each(function( index, value ) {
              if (value.Description !== "REFERENCE SOURCE") $(`#text_reference_source_${ObjectSuffix}`).append(`<option value="${value.LibCode}"> ${value.Description} </option>`); 
            });
          }
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++

        // +++++ init validations ++++++++++++++++++++++++++++++
        page_code.validate_form();

        // +++++ init maxlenght ++++++++++++++++++++++++++++++++
        page_code.validate_maxlength(`#text_control_number_${ObjectSuffix}`)
        page_code.validate_maxlength(`#text_reference_number_${ObjectSuffix}`)
        page_code.validate_maxlength(`#text_subject_${ObjectSuffix}`)
        page_code.validate_maxlength(`#text_remarks_${ObjectSuffix}`)
        page_code.validate_maxlength(`#text_submitted_by_${ObjectSuffix}`)

      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------


      // -------------------------------------------------------------------------------------
      // -- GET DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_document_details : async function (pDocument_id) {
        await axios("{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query {
              HO_Archive_Document_Get (ho_document_id: `+parseInt(pDocument_id)+`) {
                ho_document_id
                archive_no
                control_no
                category
                category_code
                branch_name
                new_bchdept_code
                ref_no
                ref_type
                ref_type_id
                file_location
                file_location_id
                file_visibility
                memo_date
                subject
                date_effectivity
                date_expiration
                remarks
                status
                deactivation_reason
                date_deactivated
                deactivated_by
                deactivation_control_no
                submitted_by
              }
            }`
          })
        }).then(response => {
          if (response.data.errors) {
            Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          } else {
            let res_data = response.data.data.HO_Archive_Document_Get;

            console.log(res_data.ref_type_id);
            console.log(res_data.ho_document_id);

            $(`#text_control_number_${ObjectSuffix}`).val(res_data.control_no);
            $(`#text_file_visibility_${ObjectSuffix}`).val(res_data.file_visibility).trigger('change');
            $(`#text_category_${ObjectSuffix}`).val(res_data.category_code).trigger('change');
            $(`#text_reference_source_${ObjectSuffix}`).val(res_data.ref_type_id).trigger('change');
            $(`#text_reference_number_${ObjectSuffix}`).val(res_data.ref_no);
            $(`#text_location_${ObjectSuffix}`).val(res_data.file_location_id).trigger('change');
            $(`#text_memo_date_${ObjectSuffix}`).val(res_data.memo_date);
            $(`#text_subject_${ObjectSuffix}`).val(res_data.subject);
            $(`#text_date_effectivity_${ObjectSuffix}`).val(res_data.date_effectivity);
            $(`#text_remarks_${ObjectSuffix}`).val(res_data.remarks);
            $(`#text_submitted_by_${ObjectSuffix}`).val(res_data.submitted_by);

            if (!(!res_data.date_expiration || !res_data.date_expiration.trim())) {
              $(`#text_date_expiration_${ObjectSuffix}`).val(res_data.date_expiration);
              $(`#text_checkbox_date_expiration_${ObjectSuffix}`).prop('checked', false).trigger('change');
            } else {
              $(`#text_checkbox_date_expiration_${ObjectSuffix}`).prop('checked', true).trigger('change');
            }
          }
        }).catch(error => { console.log(error); });
      },

      // -------------------------------------------------------------------------------------
      // -- FOR SAVING DATA ------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      save_CreateRU_data : async function(data){
        await axios("{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: JSON.stringify({
            query: `mutation {
              HO_Archive_Document_Create (
                control_no: "${data.control_number}"
                file_visibility: "${data.file_visibility}"
                ref_doc: "${data.reference_source}" 
                ref_no: "${data.reference_number}"
                allow_dup_Refno: "N",
                location_id: ${parseInt(data.location_id)}
                memo_date: "${moment(data.memo_date).format('Y-MM-DD')}"
                subject: "${data.subject}"
                date_effectivity: "${moment(data.date_effectivity).format('Y-MM-DD')}"
                date_expiration: "${moment(data.date_expiration).format('Y-MM-DD')}"
                category_id: "${data.category}"
                branch_code: "${data.branch}"
                remarks: "${data.remarks}"
                submitted_by: "${data.submitted_by}"
              ) {
                Level Message ID Status
              }
            }`
          })
        }).then( async response => {
          if (response.data.errors) console.log(response.data.errors);
          // if (response.data.errors) Swal.fire({ title: "ERROR RES: ", text: response.data.errors[0].message, icon: 'error' });
          else page_code.redirect_to("/document/show/"+response.data.data.HO_Archive_Document_Create[0].ID);
        }).catch(error => { console.log(error); });
      },

      update_CreateRU_data : async function(){
        await Swal.fire({
          title: 'Do you want to save this Transaction?',
          showDenyButton: true,
          showCancelButton: false,
          confirmButtonText: 'Save',
          denyButtonText: `Cancel`,
        }).then( async (result) => {
          entry_control_number = jQuery("#text_control_number_" + ObjectSuffix).val();
          entry_file_visibility = jQuery("#text_file_visibility_" + ObjectSuffix).val();
          entry_category = jQuery("#text_category_" + ObjectSuffix).val();
          entry_reference_source = jQuery("#text_reference_source_" + ObjectSuffix).val();
          entry_reference_number = jQuery("#text_reference_number_" + ObjectSuffix).val();
          entry_location = jQuery("#text_location_" + ObjectSuffix).val();
          entry_memo_date = jQuery("#text_memo_date_" + ObjectSuffix).val();
          entry_subject = jQuery("#text_subject_" + ObjectSuffix).val();
          entry_date_effectivity = jQuery("#text_date_effectivity_" + ObjectSuffix).val();
          entry_date_expiration = ((jQuery("#text_date_expiration_" + ObjectSuffix).val())?'"'+moment(jQuery("#text_date_expiration_" + ObjectSuffix).val()).format('Y-MM-DD')+'"':null);
          entry_remarks = jQuery("#text_remarks_" + ObjectSuffix).val();
          entry_submitted_by = jQuery("#text_submitted_by_" + ObjectSuffix).val();
            
          if (result.isConfirmed) {
            await axios("{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022", {
              method: "post",
              headers: {
                'Content-type': 'application/json',
                'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
              },
              data: JSON.stringify({
                query: `mutation {
                  HO_Archive_Document_Update (
                    ho_document_id:`+document_id+` 
                    control_no: "`+entry_control_number+`"
                    file_visibility: "`+entry_file_visibility+`"
                    ref_doc: "`+entry_reference_source+`" 
                    ref_no: "`+entry_reference_number+`"
                    location_id: `+parseInt(entry_location)+`
                    memo_date: "`+moment(entry_memo_date).format('Y-MM-DD')+`"
                    subject: "`+entry_subject+`"
                    date_effectivity: "`+moment(entry_date_effectivity).format('Y-MM-DD')+`"
                    date_expiration: `+entry_date_expiration+`
                    category_id: "`+entry_category+`"
                    branch_code: "`+entry_branch+`"
                    remarks: "`+entry_remarks+`"
                    submitted_by: "${entry_submitted_by}"
                  ) {
                    Level Message ID Status
                  }
                }`
              }) 
            }).then( response => {
              page_code.redirect_to("/document/show/"+response.data.data.HO_Archive_Document_Create[0].ID);
            }).catch(error => { console.log(error); });
          } else if (result.isDenied) {
            Swal.fire('Transaction NOT saved!', '', 'info');
          }
        });
      },
      
      // -------------------------------------------------------------------------------------
      // -- OTHER FUNCTION ------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      disable_form : function (disabled = true) {
        jQuery(`#text_control_number_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_file_visibility_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_category_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_reference_source_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_reference_number_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_location_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_memo_date_${ObjectSuffix}`).prop('disabled', disabled).prop('readonly', !disabled);
        jQuery(`#text_subject_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_date_effectivity_${ObjectSuffix}`).prop('disabled', disabled).prop('readonly', !disabled);
        jQuery(`#text_date_expiration_${ObjectSuffix}`).prop('disabled', disabled).prop('readonly', !disabled);
        jQuery(`#text_remarks_${ObjectSuffix}`).prop('disabled', disabled);
        jQuery(`#text_submitted_by_${ObjectSuffix}`).prop('disabled', disabled);
      },

      hide_hearder_buttons : function (disabled = true) {
        jQuery("#button_header_discard_" + ObjectSuffix).prop('disabled', !disabled);
        jQuery("#save_form_validate_" + ObjectSuffix).prop('disabled', disabled).hide();
        jQuery("#update_form_" + ObjectSuffix).prop('disabled', disabled).hide();
      },

      redirect_to : function (link) {
        let aHref = document.createElement("a");
        aHref.setAttribute("href", "javascript:void(0);");
        aHref.setAttribute("class", "hide");
        aHref.setAttribute("attr-href", "{{url('/')}}/headOffice/archive"+link);
        aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
        aHref.click();
        aHref.remove();
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_form : function(){
        document_entry_form = FormValidation.formValidation(
          document.getElementById("form_new_document_{{$ObjectSuffix}}"), {
            fields: {
              text_control_number_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  stringLength:{
                    min: 2,
                    max: 250,
                    message: 'The customer name must be more than 2 and less than 250 characters long.'
                  },
                  regexp: {
                    regexp: /^[a-zA-Z0-9_ ]+$/,
                    message: 'The customer name can only consist of alphabets, numbers, underscore and spaces.'
                  }
                }
              },
              text_file_visibility_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_category_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_reference_source_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_reference_number_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_location_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_branch_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_memo_date_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_subject_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_date_effectivity_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              text_date_expiration_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: "Please click checkbox if document has no expiration for comfirmation."
                  }
                }
              },
              text_remarks_{{$ObjectSuffix}}: {
                validators: {
                }
              },
              text_submitted_by_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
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
  page_code.init("{{ $ObjectSuffix }}","{{ csrf_token() }}","{{ $document_id }}");
  try{
    document.title = "{{ config('app.project_name') }} | New Document Form ";
    jQuery("#hidden_page_load").val("page_code");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
