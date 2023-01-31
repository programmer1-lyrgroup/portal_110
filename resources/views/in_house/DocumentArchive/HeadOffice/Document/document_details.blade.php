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
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/document/show/{{$document_id}}"> Details </a>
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
            <!-- <li class="navi-item" id="button_header_update_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/{{$document_id}}">
                <span class="navi-icon"><i class="flaticon-edit-1 text-primary"></i></span>
                <span class="navi-text"> Update </span>
              </a>
            </li> -->
            <li class="navi-item" id="button_header_transfer_location_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" id="button_transfer_location_form_modal_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="fas fa-file-export text-info"></i></span>
                <span class="navi-text"> Transfer Location </span>
              </a>
            </li>
            <li class="navi-item" id="button_header_deactivate_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" id="button_deactivate_form_modal_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="flaticon-close text-danger"></i></span>
                <span class="navi-text"> Deactivate </span>
              </a>
            </li>
            <li class="navi-separator my-3" id="button_header_print_separation_{{$ObjectSuffix}}"></li>
            <li class="navi-item" id="button_header_print_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" >
                <span class="navi-icon"><i class="flaticon2-print text-info"></i></span>
                <span class="navi-text"> Prints </span>
              </a>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="button_print_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="flaticon2-print text-danger"></i></span>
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
  <div class="container pb-40">
    <div class="row mb-5">
      <div class="col-lg-8 col-12">
        <div class="row mb-5">
          <div class="col-12">
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_details_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_details_{{$ObjectSuffix}}">
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> H.O. Document Details </div>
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
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_control_number_{{$ObjectSuffix}}"> CONTROL NUMBER </label>
                        <input type="text" class="form-control" id="text_control_number_{{$ObjectSuffix}}" disabled />
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_archive_number_{{$ObjectSuffix}}"> ARCHIVE NUMBER </label>
                        <input type="text" class="form-control" id="text_archive_number_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_subject_{{$ObjectSuffix}}"> SUBJECT </label>
                        <input type="text" class="form-control" id="text_subject_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_reference_number_{{$ObjectSuffix}}"> REFERENCE NUMBER </label>
                        <input type="text" class="form-control" id="text_reference_number_{{$ObjectSuffix}}" disabled />
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_reference_source_{{$ObjectSuffix}}"> REFERENCE SOURCE </label>
                        <input type="text" class="form-control" id="text_reference_source_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_memo_date_{{$ObjectSuffix}}"> REFERENCE DATE </label>
                        <input type="text" class="form-control" id="text_memo_date_{{$ObjectSuffix}}" disabled/>
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_category_{{$ObjectSuffix}}"> CATEGORY </label>
                        <input type="text" class="form-control" id="text_category_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_date_effectivity_{{$ObjectSuffix}}"> DATE EFFECTIVITY </label>
                        <input type="text" class="form-control"  id="text_date_effectivity_{{$ObjectSuffix}}" disabled/>
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_file_visibility_{{$ObjectSuffix}}"> FILE VISIBILITY </label>
                        <input type="text" class="form-control" id="text_file_visibility_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_date_expiration_{{$ObjectSuffix}}"> DATE EXPIRATION </label>
                        <input type="text" class="form-control" id="text_date_expiration_{{$ObjectSuffix}}" disabled/>
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_location_{{$ObjectSuffix}}"> LOCATION </label>
                        <input type="text" class="form-control" id="text_location_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_submitted_by_{{$ObjectSuffix}}"> SUBMITTED BY </label>
                        <input type="text" class="form-control"  id="text_submitted_by_{{$ObjectSuffix}}" disabled/>
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_ramarks_{{$ObjectSuffix}}"> REMARKS </label>
                        <input type="text" class="form-control" id="text_ramarks_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-12">
                        <label class="col-form-label" for="text_branch_{{$ObjectSuffix}}"> SOURCE OF DOCUMENT </label>
                        <input type="text" class="form-control" id="text_branch_{{$ObjectSuffix}}" disabled />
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
                    <div class="row" id="row_files_{{$ObjectSuffix}}"></div>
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
            <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_history_{{$ObjectSuffix}}">
              <div class="card">
                <div class="card-header">
                  <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_history_{{$ObjectSuffix}}">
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
                <div class="collapse show" id="collapse_HO_document_history_{{$ObjectSuffix}}" data-parent="#card_HO_document_history_{{$ObjectSuffix}}">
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
<!-- Modal Deactivation Forms -->
<div class="modal fade" id="div_modal_deactivation_form_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <form class="form" id="form_deactivation_{{$ObjectSuffix}}">
        <div class="modal-header violet p-4">
          <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> DEACTIVATION FORM </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_deactivation_control_number_{{$ObjectSuffix}}"> CONTROL NUMBER <span class="text-danger"> *</span></label>
              <input type="text" name="input_deactivation_control_number_{{$ObjectSuffix}}" class="form-control" id="input_deactivation_control_number_{{$ObjectSuffix}}">
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_deactivation_date_{{$ObjectSuffix}}"> DATE DEACTIVATE <span class="text-danger"> *</span></label>
              <input type="text" name="input_deactivation_date_{{$ObjectSuffix}}" class="form-control" id="input_deactivation_date_{{$ObjectSuffix}}" readonly >
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-12">
              <label class="col-form-label" for="input_deactivation_reason_{{$ObjectSuffix}}"> DEACTIVATION REASON <span class="text-danger"> *</span></label>
              <textarea name="input_deactivation_reason_{{$ObjectSuffix}}" class="form-control" id="input_deactivation_reason_{{$ObjectSuffix}}" rows="10" ></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer p-3">
          <button type="submit" id="button_deactivate_action_{{$ObjectSuffix}}" class="btn btn-light-danger font-weight-bold"><i class="fas fa-window-close"></i> Deactivate </button>
          <button type="button" class="btn btn-light-mute font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Cancel </button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal File Upload Forms -->
<div class="modal fade" id="div_modal_updload_file_form_{{$ObjectSuffix}}" data-backdrop="static" role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <form class="form" id="form_upload_file_{{$ObjectSuffix}}">
        <div class="modal-header violet p-4">
          <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> UPLOAD FILE FORM </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
            <div class="form-group row mb-10">
              <div class="col-6">
                <label class="col-form-label" for="input_upload_file_{{$ObjectSuffix}}"> Attach File <span class="text-danger"> *</span></label>
                <input type="file" name="input_upload_file_{{$ObjectSuffix}}" class="form-control" id="input_upload_file_{{$ObjectSuffix}}" >
              </div>
              <div class="col-6">
                <label class="col-form-label" for="input_upload_title_{{$ObjectSuffix}}"> File Title <span class="text-danger"> *</span></label>
                <input type="text" name="input_upload_title_{{$ObjectSuffix}}" class="form-control" id="input_upload_title_{{$ObjectSuffix}}"  >
              </div>
            </div>
        </div>
        <div class="modal-footer p-3">
          <button type="submit" id="button_submit_updload_file_{{$ObjectSuffix}}" class="btn btn-light-success font-weight-bold"><i class="fas fa-window-close"></i> Submit </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var index_document_details = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let CSRF_token;

    let document_id;
    let document_res;
    let document_history_res;

    let active_status_countdown;

    let validate_deactivation;
    let validate_upload_file;

    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_api_file_locations = async function () {
      return await pfn_api(`{{ route('z011.locations') }}`).catch( error => { console.log(`ERROR RES ${error}`); });
    };

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init: async function(pObjectSuffix,pCSRF_token,pDocument_id){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        document_id = pDocument_id
        
        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();
        
        // jQuery("#button_header_update_" + ObjectSuffix).hide();
        jQuery("#button_header_deactivate_" + ObjectSuffix).hide();
        jQuery("#button_header_print_separation_" + ObjectSuffix).hide();
        jQuery("#button_header_print_" + ObjectSuffix).hide();

        index_document_details.get_data_document_details(document_id).then( function () {
          index_document_details.get_data_document_history(pDocument_id);
        });

        index_document_details.validate_deactivation_form();
        index_document_details.validate_upload_file_form();

        // +++++ init date range +++++++++++++++++++++++++++++++
        index_document_details.init_datepicker("#input_deactivation_date_" + ObjectSuffix);

        // +++++ init select +++++++++++++++++++++++++++++++++++

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        
        // +++++ init Fill tables ++++++++++++++++++++++++++++++ 
        
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_deactivate_form_modal_${ObjectSuffix}`).on("click", function() {
          $(`#div_modal_deactivation_form_${ObjectSuffix}`).modal('toggle');
        });

        $(`#button_transfer_location_form_modal_${ObjectSuffix}`).on("click", async function() {
          let locations = [];
          await get_api_file_locations().then(async response => {
            $(response.data.data).each(function( index, value ) {
              locations.push({value: value.id, text: value.name});
            })
          });

          let selected_location = await Swal.fire({
            title: 'Select field validation',
            input: 'select',
            inputOptions: locations.reduce((obj, item) => {
              obj[item.value] = item.text;
              return obj;
            }, {}),
            inputPlaceholder: 'Select a Location',
            showCancelButton: true
          });

          if (selected_location.value) {
            console.log('selected_location.value');
            console.log(selected_location.value);
            await pfn_api(`{{ route('z011.file.transfer_location') }}`, {
              file_id: document_id,
              location_id: selected_location.value
            }).then(async response => {
              Swal.fire(`File transferred!`);

              let aHref = document.createElement("a");
              aHref.setAttribute("href", "javascript:void(0);");
              aHref.setAttribute("class", "hide");
              aHref.setAttribute("attr-href", "{{url('/')}}/headOffice/archive/document/show/"+document_id);
              aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
              aHref.click();
              aHref.remove();

            }).catch( error => { console.log(`ERROR RES ${error}`); });
          } else {
            Swal.fire('You select nothing', '', 'error')
          }
        });

        

        jQuery(`#button_print_${ObjectSuffix}`).on('click',async function() {
          await axios(`{{ route('z011.files.receipt') }}`, {
            method: "post",
            headers: {
              'Content-type': 'application/json',
              'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
            },
            data: { id: document_id}
          }).then(response => {
            AppUtility.open_window(response.data.data,'emp', CSRF_token);
          }).catch(error => { console.log(error); });
        });

        $("#form_deactivation_" + ObjectSuffix).submit(function(e){
          e.preventDefault();
          validate_deactivation.validate().then( function (response) {
            if(response === 'Valid') {
              index_document_details.mutate_deactivate_documents(document_id).then( function () {
                jQuery("#div_modal_deactivation_form_" + ObjectSuffix).modal('hide');
              });
            }
          }); 
        });

        $("#form_upload_file_" + ObjectSuffix).submit(function(e){
          e.preventDefault();
          validate_upload_file.validate().then( function (response) {
            if(response === 'Valid') {
              index_document_details.mutate_upload_file();
            }
          });   
        });
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
             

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

      // -------------------------------------------------------------------------------------
      // -- GET DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_document_details : async function (pDocument_id) {
        await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query{
              HO_Archive_Document_Get(ho_document_id: ${pDocument_id}) {
                ho_document_id
                archive_no
                control_no
                category
                business_unit
                branch_name
                branch_w_company
                ref_no
                ref_type
                file_location
                file_visibility
                memo_date
                subject
                date_effectivity
                date_expiration
                remarks
                status
                publicFiles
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
            document_res = response.data.data.HO_Archive_Document_Get;

            let status_bg_color, status_text_color, file_type;
            let attached_files = JSON.parse(document_res.publicFiles).publicFiles;

            jQuery("#text_archive_number_" + ObjectSuffix).val(document_res.archive_no);
            jQuery("#text_control_number_" + ObjectSuffix).val(document_res.control_no);
            jQuery("#text_file_visibility_" + ObjectSuffix).val(document_res.file_visibility);
            jQuery("#text_category_" + ObjectSuffix).val(document_res.category);
            jQuery("#text_business_unit_" + ObjectSuffix).val(document_res.business_unit);
            jQuery("#text_branch_" + ObjectSuffix).val(document_res.branch_w_company);
            jQuery("#text_reference_source_" + ObjectSuffix).val(document_res.ref_type);
            jQuery("#text_reference_number_" + ObjectSuffix).val(document_res.ref_no);
            jQuery("#text_location_" + ObjectSuffix).val(document_res.file_location);
            jQuery("#text_memo_date_" + ObjectSuffix).val(moment(document_res.memo_date).format('MMMM DD, Y'));
            jQuery("#text_subject_" + ObjectSuffix).val(document_res.subject);
            jQuery("#text_date_effectivity_" + ObjectSuffix).val(moment(document_res.date_effectivity).format('MMMM DD, Y'));
            jQuery("#text_date_expiration_" + ObjectSuffix).val((document_res.date_expiration) ? moment(document_res.date_expiration).format('MMMM DD, Y') : null);
            jQuery("#text_submitted_by_" + ObjectSuffix).val(document_res.submitted_by);
            jQuery("#text_ramarks_" + ObjectSuffix).val(document_res.remarks);

            /* <===== STATUS CARD =====> */
            // status paragraph
            if (document_res.status==='PENDING') { // PENDING
              let status_icon_date_effective = ((moment().isSameOrAfter(moment(document_res.date_effectivity).format('Y-MM-DD'))) ? 'flaticon2-check-mark text-success' :  'flaticon2-delete text-danger');
              let status_icon_has_file = ((attached_files.length > 0) ? 'flaticon2-check-mark text-success' :  'flaticon2-delete text-danger');

              jQuery("#button_header_update_" + ObjectSuffix).show();

              status_bg_color = 'bg-light-warning';
              status_text_color = 'text-warning';

              if (attached_files.length <= 0) {
                jQuery("#div_modal_updload_file_form_" + ObjectSuffix).modal('toggle');
              }

              $(`#div_content_status_${ObjectSuffix}`).append(`
                <ul class="list-unstyled mt-6">
                  <li> Requirements to activate this document:
                    <ul>
                      <li><i class="${status_icon_date_effective}"></i> Date Effective. </li>
                      <li><i class="${status_icon_has_file}"></i> Atleast one file attached. </li>
                    </ul>
                  </li>
                </ul>
                <button type="button" class="btn btn-primary font-weight-bold mt-7 px-6 py-2" id="button_modal_upload_file_form_{{$ObjectSuffix}}"> Upload File </button>
              `);
            } else if (document_res.status==='ACTIVE') { // ACTIVE
              status_bg_color = 'bg-light-success';
              status_text_color = 'text-success';

              jQuery(`#button_header_deactivate_${ObjectSuffix}`).show();
              jQuery(`#div_content_status_${ObjectSuffix}`).append(`
                <button type="button" class="btn btn-primary font-weight-bold my-4 px-6 py-2" id="button_modal_upload_file_form_{{$ObjectSuffix}}">
                  Upload Additional File
                </button>
              `);
            } else if (document_res.status==='EXPIRED') { // EXPIRED
              status_bg_color = 'bg-light-primary';
              status_text_color = 'text-primary';
              jQuery("#button_header_actions_" + ObjectSuffix).hide();
            } else if (document_res.status==='DEACTIVATED') { // DEACTIVATED
              status_bg_color = 'bg-light-danger';
              status_text_color = 'text-danger';
              
              jQuery("#button_header_actions_" + ObjectSuffix).hide();

              $('#div_content_status_' + ObjectSuffix).append(`
                <ul class="list-unstyled mt-6 mb-0">
                  <li> Reason:
                    <ul>
                      <li> `+document_res.deactivation_reason+` </li>
                    </ul>
                  </li>
                  <li class="mt-6 mb-0"> Date Deactivated:
                    <ul>
                      <li class="font-weight-bolder"> `+ moment(document_res.date_deactivated).format('MMMM DD, Y') +` </li>
                    </ul>
                  </li>
                  <li class="my-0"> Control Number:
                    <ul>
                      <li class="font-weight-bolder"> `+ document_res.deactivation_control_no +` </li>
                    </ul>
                  </li>
                </ul>
              `);
            }
            // status card color (background)
            jQuery("#card_status_" + ObjectSuffix).addClass(status_bg_color);
            // status header color (text-color)
            jQuery("#text_status_" + ObjectSuffix).text(document_res.status).addClass(status_text_color);
              
            if (attached_files.length > 0) {
              jQuery(attached_files).each(function( index, value ) {
                let images = ['','image/jpeg','image/png'];
                file_type = (value.file_type === 'application/pdf') ? 'pdf': (($.inArray(value.file_type, images) ? 'jpg': 'file'));
                jQuery('#row_files_' + ObjectSuffix).append(`
                  <div class="col-xl-3 col-lg-6 col-md-4 col-sm-12 mb-3">
                    <div class="card card-custom card-stretch border">
                      <div class="card-body">
                        <a href="javascript:void(0);" onclick="javascript:index_document_details.open_file(this, ${document_res.ho_document_id});" attr-public_path="`+ value.public_path + `" attr-file_tpye="`+file_type + `">
                          <div class="d-flex flex-column align-items-center">
                            <img alt="" class="max-h-65px mb-8" src="assets/media/svg/files/`+file_type+`.svg" />
                            <p class="font-weight-bolder font-size-md text-dark-50 mb-0">`+value.title+`</p>
                            <p class="font-weight-lighter font-size-sm text-dark-50 mb-0">`+ value.file_name +`</p>
                            <p class="font-weight-light font-size-xm text-break text-dark-50">`+value.file_size+`</p>
                          </div>
                        </a>
                      </div>
                    </div>
                  </div>
                `); 
              });
            } else {
              jQuery('#row_files_' + ObjectSuffix).append(`
                <div class="col-8">
                  <div class="dropzone dropzone-default dropzone-primary" id="button_modal_upload_file_dropbox_{{$ObjectSuffix}}">
                    <div class="dropzone-msg dz-message needsclick">
                      <h3 class="dropzone-msg-title"> This document has no attached file. Click to upload files. </h3>
                      <span class="dropzone-msg-desc"> Accepted file type image/* .pdf </span>
                    </div>
                  </div>
                </div>
              `).addClass('row justify-content-center');
            }

            jQuery("#button_modal_upload_file_form_"+ObjectSuffix).add("#button_modal_upload_file_dropbox_"+ ObjectSuffix).on("click", function() {
              jQuery("#div_modal_updload_file_form_" + ObjectSuffix).modal('toggle');
            });
          }
        }).catch(error => { console.log(error); });
      },

      open_file : function (obj, p_document_id) {
        console.log('p_document_id');
        console.log(p_document_id);
        if ($(obj).attr('attr-file_tpye') === 'pdf') {
          AppUtility.open_window($(obj).attr('attr-public_path'),'ho_docs',CSRF_token,"1", 'HO_Archive', 'HO-DOCS', p_document_id);
        } else {
          AppUtility.open_window_images($(obj).attr('attr-public_path'),'ho_docs',CSRF_token,"1", 'HO_Archive', 'HO-DOCS', p_document_id);
        }
        index_document_details.get_data_document_history(p_document_id);

      },
      
      get_data_document_history : async function (pDocument_id) {
        await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query{
              HO_Archive_Status_History_Get ( record_type: HO_DOCS, ref_id: "`+pDocument_id+`" ) {
                action, date, responsible, remarks, log_date
              }
            }`
          })
        }).then(response => {
          if (response.data.errors) {
            Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          } else {
            let history_label_icon, history_label_action, history_text_color;
            document_history_res = response.data.data.HO_Archive_Status_History_Get;
            
            $(`#div_document_history_${ObjectSuffix}`).empty();

            jQuery(document_history_res).each(function( index, value ) {
              if (value.action === 'CREATE') {
                history_text_color = 'success';
                history_label_icon = 'mdi mdi-file-plus icon-xl text-'+history_text_color;
                history_label_action = 'CREATED';
              }
              else if (value.action === 'UPLOAD FILES') {
                history_text_color = 'info';
                history_label_icon = 'mdi mdi-file-upload icon-xl text-'+history_text_color;
                history_label_action = 'FILE UPLOADED';
              }
              else if (value.action === 'DEACTIVATED') {
                history_text_color = 'danger';
                history_label_icon = 'mdi mdi-file-remove icon-xl text-'+history_text_color;
                history_label_action = 'DEACTIVATED';
              }
              else {
                history_text_color = 'dark';
                history_label_icon = 'mdi mdi-file-alert icon-xl text-'+history_text_color;
                history_label_action = value.action;
              }

              $(`#div_document_history_${ObjectSuffix}`).append(`
                <div class="timeline-item text-break">
                  <div class="timeline-label d-flex flex-column">
                    <span class="font-weight-bolder text-dark-50" style="font-size: 0.7rem;font-weight: 400;">`+moment(value.log_date).format('MM-DD-Y')+`</span>
                    <span class="text-dark-50" style="font-size: 0.9rem;font-weight: 400;">`+moment(value.log_date).format('hh:mm a')+`</span>
                  </div>
                  <div class="timeline-badge">
                    <i class="`+history_label_icon+`"></i>
                  </div>
                  <div class="timeline-content d-flex flex-column text-muted font-weight-light">
                    <div>
                      <span class="label label-inline label-light-`+history_text_color+` font-weight-bolder ">`+history_label_action+`</span>
                      <span class="font-size-sm">`+value.responsible+`</span>
                    </div>
                    <span class="font-size-sm">`+value.remarks+`</span>
                  </div>
                </div>
              `); 
            });
          }
        }).catch(error => { console.log(error); });
      },

      // -------------------------------------------------------------------------------------
      // -- ACTIONS (API) --------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      mutate_deactivate_documents : async function (pDocument_id) {
        await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: {
            query:`mutation ($ho_document_id: ID!, $control_no: String!, $date_deactivation: Date!, $reason: String!) {HO_Archive_Document_Deactivation_Create( ho_document_id: $ho_document_id, control_no: $control_no, date_deactivation: $date_deactivation, reason: $reason){ Message, ID, Status, Level }}`,
            variables: {
              ho_document_id: parseInt(pDocument_id),
              control_no: jQuery("#input_deactivation_control_number_" + ObjectSuffix).val(),
              date_deactivation: moment(jQuery("#input_deactivation_date_" + ObjectSuffix).val()).format('Y-MM-DD'),
              reason: jQuery("#input_deactivation_reason_" + ObjectSuffix).val()
            }
          } 
        }).then(response => {
          let hasError = false;
          try { if (response.data.errors) hasError = true; } catch (e) {}
          if (hasError) {
            Swal.fire({ title: 'Error!', html: response.data.errors[0].extensions.validation.GlobalMessage[0], icon: 'error' });
          } else {
            Swal.fire({ title: 'Deativated!', icon: 'success' });
            index_document_details.redirect_back_page();
          }
        }).catch(error => {
          console.log(error);
        });
      },

      mutate_upload_file : async function () {
        let formData = new FormData();
        formData.append('operations', '{ "query": "mutation ($file: Upload! $ho_document_id: ID! $title: String) {HO_Archive_Document_Upload_SingleFile(file: $file, ho_document_id: $ho_document_id, title: $title ){Level,Message,Status,Public_Path,ID}}", "variables": { "file": null, "ho_document_id": '+document_id+', "title": "'+jQuery('#input_upload_title_{{$ObjectSuffix}}').val()+'" } }');
        formData.append('map', '{ "0": ["variables.file"] }');
        formData.append('0', jQuery('#input_upload_file_{{$ObjectSuffix}}')[0].files[0]);

        await axios({
          url: '{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022',
          method: "post",
          dataType: 'json',
          data: formData,
          headers: {
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          }
        }).then( async response => {
          console.log(response);
          if (response.data.errors) {
            Swal.fire({ title: 'Error!', text: response.data.errors[0].message, icon: 'warning' });
          } else {
            await Swal.fire({ title: 'Uploaded!', icon: 'success' });
          }
          index_document_details.redirect_back_page();
        }).catch(error => console.log(error));
      },  

      // -------------------------------------------------------------------------------------
      // -- OTHER FUNCTIONS (API) ------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      redirect_back_page : function () {
        let aHref = document.createElement("a");
            aHref.setAttribute("href", "javascript:void(0);");
            aHref.setAttribute("class", "hide");
            aHref.setAttribute("attr-href", "{{url('/')}}/headOffice/archive/document/show/"+document_id);
            aHref.setAttribute("onclick","javascript:MainApp.setPage(this);");
            aHref.click();
            aHref.remove();

        try{$(".modal-backdrop").remove();}catch(e){}
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_deactivation_form:function(){
        validate_deactivation = FormValidation.formValidation(
          document.getElementById("form_deactivation_" + ObjectSuffix), {
            fields: {
              input_deactivation_control_number_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This feild is required.'
                  }
                }
              },
              input_deactivation_date_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This feild is required.'
                  }
                }
              },
              input_deactivation_reason_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This feild is required.'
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

      validate_upload_file_form:function(){
        validate_upload_file = FormValidation.formValidation(
          document.getElementById("form_upload_file_" + ObjectSuffix), {
            fields: {
              input_upload_title_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This feild is required.'
                  }
                }
              },
              input_upload_file_{{$ObjectSuffix}}: {
                validators: {
                  notEmpty: {
                    message: 'This feild is required.'
                  },
                  file: {
                    type: 'image/png,image/jpeg,image/jpg,application/pdf',
                    message: 'Accepted file type .png .jpeg .jpg .pdf',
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
      }
    };
  }();
</script>

<script type="text/javascript">
  index_document_details.init("{{$ObjectSuffix}}","{{csrf_token()}}","{{$document_id}}");
  try{
    document.title = "{{ config('app.project_name') }} | Documents Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>