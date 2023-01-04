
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
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/">
                <span class="navi-icon"><i class="flaticon-edit-1 text-primary"></i></span>
                <span class="navi-text"> Update Folder </span>
              </a>
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/">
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
      <div class="col-lg-4 col-12">
        <div class="row mb-5">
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
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_control_number_{{$ObjectSuffix}}"> RR NUMBER </label>
                        <input type="text" class="form-control" id="text_control_number_{{$ObjectSuffix}}" disabled />
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_archive_number_{{$ObjectSuffix}}"> RR DATE </label>
                        <input type="text" class="form-control" id="text_archive_number_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_business_unit_{{$ObjectSuffix}}"> RECEIVED BY: </label>
                        <input type="text" class="form-control" id="text_business_unit_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_business_unit_{{$ObjectSuffix}}"> SUBMITTED BY: </label>
                        <input type="text" class="form-control" id="text_business_unit_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_branch_{{$ObjectSuffix}}"> REMARKS </label>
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
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_control_number_{{$ObjectSuffix}}"> FOLDER NAME </label>
                        <input type="text" class="form-control" id="text_control_number_{{$ObjectSuffix}}" disabled />
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_archive_number_{{$ObjectSuffix}}"> SELLER'S NAME </label>
                        <input type="text" class="form-control" id="text_archive_number_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_business_unit_{{$ObjectSuffix}}"> BUYER'S NAME </label>
                        <input type="text" class="form-control" id="text_business_unit_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-12">
                        <label class="col-form-label" for="text_branch_{{$ObjectSuffix}}"> LOCATION OF PROPERTY </label>
                        <input type="text" class="form-control" id="text_branch_{{$ObjectSuffix}}" disabled />
                      </div>
                    </div>
                    <div class="form-group row mb-1">
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_reference_source_{{$ObjectSuffix}}"> ACTUAL DATE PAID </label>
                        <input type="text" class="form-control" id="text_reference_source_{{$ObjectSuffix}}" disabled />
                      </div>
                      <div class="col-lg-6 col-12">
                        <label class="col-form-label" for="text_reference_number_{{$ObjectSuffix}}"> REMARKS </label>
                        <input type="text" class="form-control" id="text_reference_number_{{$ObjectSuffix}}" disabled />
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


        <div class="row mb-5">
          <div class="col-6">
            <div class="card card-custom gutter-b card-stretch">
              <div class="card-body pt-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-end">
                  <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="ki ki-bold-more-hor"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                      <ul class="navi navi-hover">
                        <li class="navi-header font-weight-bold py-4">
                          <span class="font-size-lg">Choose Label:</span>
                          <i class="flaticon2-information icon-md text-muted" data-toggle="tooltip" data-placement="right" title="Click to learn more..."></i>
                        </li>
                        <li class="navi-separator mb-3 opacity-70"></li>
                        <li class="navi-item">
                          <a href="#" class="navi-link">
                            <span class="navi-text">
                              <span class="label label-xl label-inline label-light-success">Customer</span>
                            </span>
                          </a>
                        </li>
                        <li class="navi-item">
                          <a href="#" class="navi-link">
                            <span class="navi-text">
                              <span class="label label-xl label-inline label-light-danger">Partner</span>
                            </span>
                          </a>
                        </li>
                        <li class="navi-item">
                          <a href="#" class="navi-link">
                            <span class="navi-text">
                              <span class="label label-xl label-inline label-light-warning">Suplier</span>
                            </span>
                          </a>
                        </li>
                        <li class="navi-item">
                          <a href="#" class="navi-link">
                            <span class="navi-text">
                              <span class="label label-xl label-inline label-light-primary">Member</span>
                            </span>
                          </a>
                        </li>
                        <li class="navi-item">
                          <a href="#" class="navi-link">
                            <span class="navi-text">
                              <span class="label label-xl label-inline label-light-dark">Staff</span>
                            </span>
                          </a>
                        </li>
                        <li class="navi-separator mt-3 opacity-70"></li>
                        <li class="navi-footer py-4">
                          <a class="btn btn-clean font-weight-bold btn-sm" href="#">
                          <i class="ki ki-plus icon-sm"></i>Add new</a>
                        </li>
                      </ul>
                      <!--end::Navigation-->
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-7">
                  <div class="d-flex flex-column">
                    <a href="#" class="text-dark font-weight-bold text-hover-primary font-size-h4 mb-0"> Folder 1 </a>
                    <span class="text-muted font-weight-bold"> Jose Ibarrientos </span>
                    <span class="text-dark-75 font-weight-bolder mr-2"> Seller </span>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-7">
                  <div class="d-flex flex-column">
                    <span class="text-muted font-weight-bold"> Jose Ibarrientos </span>
                    <span class="text-dark-75 font-weight-bolder mr-2"> Seller </span>
                  </div>
                </div>
                <p class="mb-7">
                  Barrio of Mabaus, Carmen, Davao del Norte <br>
                  <span class="text-dark-75 font-weight-bolder mr-2"> Location of Property </span>
                </p>
                <div class="mb-7">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-dark-75 font-weight-bolder mr-2">Actual Date Paid:</span>
                    <a href="#" class="text-muted text-hover-primary"> January 08, 2022 </a>
                  </div>
                  <div class="d-flex justify-content-between align-items-cente my-1">
                    <span class="text-dark-75 font-weight-bolder mr-2">  </span>
                    <a href="#" class="text-muted text-hover-primary">44(76)34254578</a>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-dark-75 font-weight-bolder mr-2">Location:</span>
                    <span class="text-muted font-weight-bold">Barcelona</span>
                  </div>
                </div>
                <a href="#" class="btn btn-block btn-sm btn-light-warning font-weight-bolder text-uppercase py-4">write message</a>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card card-custom gutter-b card-stretch">
              <div class="card-body pt-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center mt-10 mb-7">
                  <div class="d-flex flex-column">
                    <a href="#" class="text-dark font-weight-bold text-hover-primary font-size-h4 mb-0"> Folder 1 </a>
                    <span class="text-muted font-weight-bold"> Jose Ibarrientos </span>
                    <span class="text-dark-75 font-weight-bolder mr-2"> Seller </span>
                  </div>
                </div>
                <p class="mb-7">
                  Barrio of Mabaus, Carmen, Davao del Norte <br>
                  <span class="text-dark-75 font-weight-bolder mr-2"> Location of Property </span>
                </p>
                <div class="mb-7">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-dark-75 font-weight-bolder mr-2">Actual Date Paid:</span>
                    <a href="#" class="text-muted text-hover-primary"> January 08, 2022 </a>
                  </div>
                  <div class="d-flex justify-content-between align-items-cente my-1">
                    <span class="text-dark-75 font-weight-bolder mr-2">  </span>
                    <a href="#" class="text-muted text-hover-primary">44(76)34254578</a>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-dark-75 font-weight-bolder mr-2">Location:</span>
                    <span class="text-muted font-weight-bold">Barcelona</span>
                  </div>
                </div>
                <a href="#" class="btn btn-block btn-sm btn-light-warning font-weight-bolder text-uppercase py-4">write message</a>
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
                    <div class="card-label"><i class="fas fa-address-card icon-md"></i> Document List 2 </div>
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
                    <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="w2dt_documents_{{$ObjectSuffix}}"></table>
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
                    <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="dt_documents_{{$ObjectSuffix}}"></table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="accordion accordion-solid accordion-svg-toggle" id="card_HO_document_details_{{$ObjectSuffix}}">
          <div class="card">
            <div class="card-header">
              <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapse_HO_document_details_{{$ObjectSuffix}}">
                <div class="card-label"><i class="fas fa-address-card icon-md"></i> Document List 2 </div>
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
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="2dt_documents_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
        </div>
      </div>



    </div>
  </div>
</div>


@php
  $now = Carbon\Carbon::now()->format('m-d-Y');
@endphp
<!-- <div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">               
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Incoming Document Form </mark></label>
    </div>
    <div class="d-flex align-items-center flex-wrap mr-2">
      <button type="button" class="btn btn-sm btn-danger mr-2"
        onclick="javascript:MainApp.setPage(this);"
        attr-href="{{url('/')}}/legal/archive/transactions"> 
        <i class="flaticon2-back-1 icon-lg"></i> Back 
      </button>
      @if($Transaction_New =='1')
      <button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
        <i class="la la-save icon-lg"></i> Save
      </button>
      @endif
    </div>
  </div>        
</div> -->
<div class="d-flex flex-column-fluid">
  <div class="container">
    <form class="form" id="form_incoming_{{$ObjectSuffix}}">
      <div class="form-group row mb-4">
        <div class="col-12">
          <div class="accordion accordion-solid accordion-svg-toggle" id="accordionBorrowingForm_{{$ObjectSuffix}}">
            <div class="card">
              <div class="card-header">
                <div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseIncomingInformation_{{$ObjectSuffix}}">
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Incoming Documents Form </div>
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
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Encoded By <span style="color:red;"> *</span></label>
                      <input type="text" class="form-control" disabled="disabled" maxlength="80" id="text_rr_number_{{$ObjectSuffix}}" />
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <label class="col-form-label" for="text_rr_number_{{$ObjectSuffix}}"> Remarks </label>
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
                  <div class="card-label"><i class="fas fa-address-card icon-md"></i> Attached Document </div>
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
                      <button type="button" class="btn btn-primary mr-2" id="button_add_document_show_modal_{{$ObjectSuffix}}"> Add Document </button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-12 mt-5">
                      <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_attached_document_{{$ObjectSuffix}}" style="width:100%">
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
 <!-- Modal -->
<div class="modal fade" id="div_add_document_modal_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="h5_modal_title_{{$ObjectSuffix}}"> Incoming Information </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="row">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold mb-3"> FOLDER INFORMATION </h3>
          </div>
          <div class="col-6">
            <div class="form-group row">
              <div class="col-12">
                <label for="text_folder_name_{{$ObjectSuffix}}"> Folder Name <span style="color:red;"> *</span></label>
                <input type="text" class="form-control" id="text_folder_name_{{$ObjectSuffix}}" @if(!$Transaction_New) disabled="disabled" @endif>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_seller_{{$ObjectSuffix}}"> Name Seller <span style="color:red;"> *</span></label>
                <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" @if(!$Transaction_New) disabled="disabled" @endif>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_date_paid_{{$ObjectSuffix}}"> Actual Date Paid <span style="color:red;"> *</span></label>
                <input type="text" class="form-control" id="text_date_paid_{{$ObjectSuffix}}" @if(!$Transaction_New) disabled="disabled" @endif>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group row">
              <div class="col-12">
                <label for="text_location_of_property_{{$ObjectSuffix}}"> Location of Property <span style="color:red;"> *</span></label>
                <textarea class="form-control" id="text_location_of_property_{{$ObjectSuffix}}" @if(!$Transaction_New) disabled="disabled" @endif rows="6"></textarea>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_remarks_{{$ObjectSuffix}}"> Remarks </label>
                <input type="text" class="form-control" id="text_remarks_{{$ObjectSuffix}}" @if(!$Transaction_New) disabled="disabled" @endif>
              </div>
            </div>
          </div>
        </div>
        <div class="separator separator-dashed mb-5"></div>
        <h5 class="font-size-lg text-dark font-weight-bold mt-2"> CONTENT OF FOLDER </h5>
        <div class="form-group row">
          <div class="col-6 my-2">
            <label> Document Prepared <span style="color:red;"> *</span></label>
            <input type="text" class="form-control" id="text_document_content_reference_number_start_{{$ObjectSuffix}}">
          </div>
          <div class="col-6 my-2">
            <label> BIR </label> 
            <input type="text" class="form-control" id="text_document_content_reference_number_end_{{$ObjectSuffix}}">
          </div>
          <div class="col-6 my-2">
            <label> Actual </label> 
            <input type="text" class="form-control" id="text_document_content_reference_number_end_{{$ObjectSuffix}}">
          </div>
          <div class="col-6 my-2">
            <label> Copies </label> 
            <input type="text" class="form-control" id="text_document_content_reference_number_end_{{$ObjectSuffix}}">
          </div>
          <div class="col-12 my-2">
            <label> Remarks </label> 
            <input type="text" class="form-control" id="text_document_content_reference_number_end_{{$ObjectSuffix}}">
          </div>
          <div class="col-12 text-right">
            <button type="button" id="button_add_document_content_{{$ObjectSuffix}}" class="btn btn-primary w-25"> ADD </button>
          </div>
        </div>

        <!-- <div class="d-flex justify-content-between align-items-center mb-3"> -->

        <div class="form-group row">
          <div class="col-12">
            <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" id="table_document_content_{{$ObjectSuffix}}" style="width:100%">
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="button_add_document_{{$ObjectSuffix}}" data-dismiss="modal">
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
    let xhr;
    let search_lookup = 0;

    let ObjectSuffix;
    let CSRF_token;

    let table_name_attached_document;
    let table_name_document_content;

      // --------------------------------------------------------------------------------------------
      // -- Incoming Details variables
      // --------------------------------------------------------------------------------------------
      let incoming = "";

      // data table
      let dt_attached_document;
      let dt_document_content;

      // incoming
      let rr_number = "";
      let rr_date = moment().format('MM/DD/YYYY');

      // incoming attached branch
      let branch_bchdept_code = "";

      // incoming attached documents
      let attached_documents = [];
      // let attached_documents = [
        //     {
        //       "document_id": 1,
        //       "date": "2021-12-05T16:00:00.000000Z",
        //       "type_code": "D_T_8",
        //       "branch_code":"BCS",
        //       "status":"IN_code_lib",
        //       "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
        //       "document_type": { "LibCode": 'D_T_8', "Description": 'DELIVERY RECEIPTS (QUALITY TESTING)' },
        //       "locations": [{ "document_id": 1, "document_location_id": 1, "name": "Rack 7, column 2, row 2" }],
        //       "contents": [
        //         { "document_content_id": 1, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" },
        //         { "document_content_id": 2, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" }
        //       ]
        //     }
      // ]; 
      let attached_document_date;
      let document_id = null;

      // incoming attached document type
      let attached_documents_type;
      let attached_document_type_code = "";
      let attached_document_type_description = "";
      let attached_documents_content_type;
      let attached_documents_content_reference_name;
      
      // incoming attached document locations
      let attached_document_locations = [];
      let attached_document_location_name = "";
      
      // incoming attached document contents
      let attached_document_contents = [];
      let attached_document_content_reference_name = "";
      let attached_document_content_reference_number_end = "";
      let attached_document_content_reference_number_start = "";
      let attached_document_content_reference_number = "";
      
      // --------------------------------------------------------------------------------------------
      // -- END => Incoming Details variables
      // --------------------------------------------------------------------------------------------

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    
    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        table_name_attached_document = '#table_attached_document_' + ObjectSuffix;
        table_name_document_content = '#table_document_content_' + ObjectSuffix;

        // init tables
        incoming_CRU.init_data_table_attached_document();
        incoming_CRU.init_data_table_attached_document2();
        // init modals
        incoming_CRU.init_modal_add_document_form();

        incoming_CRU.get_data();



        // Disable reference name input
        jQuery("#text_document_content_reference_name_" + ObjectSuffix).prop('disabled', true).val('series');
        jQuery("#div_for_others_form_" + ObjectSuffix).hide();
        // Disable/Enable reference name input if change
        jQuery("#text_document_content_type_" + ObjectSuffix).change(function() {
          swal.fire({
            title: 'Warning!',
            text: "List of data will remove. Do you want to continue?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
            if (result.isConfirmed) {
              if ($(this).val() === 'series') {
                jQuery("#text_document_content_reference_name_" + ObjectSuffix).prop('disabled', true).val('series');
                jQuery("#div_for_others_form_" + ObjectSuffix).hide();
                jQuery("#div_for_series_form_" + ObjectSuffix).show();
              } else {
                jQuery("#text_document_content_reference_name_" + ObjectSuffix).prop('disabled', false).val('');
                jQuery("#div_for_others_form_" + ObjectSuffix).show();
                jQuery("#div_for_series_form_" + ObjectSuffix).hide();
              }
            } else {
              
            }
          });
        });

        jQuery("#button_add_document_show_modal_" + ObjectSuffix).on("click",function() {
          MainApp.unblockUI();
          jQuery("#div_add_document_modal_" + ObjectSuffix).modal('toggle');
          incoming_CRU.fill_data_table_document_content(attached_document_contents);
        });

        jQuery("#button_add_document_" + ObjectSuffix).on("click",function() {
          incoming_CRU.add_attached_document();
          incoming_CRU.fill_data_table_attached_document(attached_documents); // for updating datatable
        });

        jQuery("#button_add_document_content_" + ObjectSuffix).on("click",function() {
          incoming_CRU.add_attached_document_content();
        });

        // jQuery("#button_save_" + ObjectSuffix).on("click",function() {
        //   incoming_CRU.validate_data();
        //   incoming_CRU.save_CreateRU_data();
        // });
      }, // End of init:function()

      // -------------------------------------------------------------------------------------
      // -- INIT DATA TABLES -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------

      

      init_data_table_attached_document2:function () {
        try{
          let dt_attached_document2 = $("#2dt_documents_"+ObjectSuffix).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[5,'asc']]
            ,columns:[
              { data: "folder_name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "seller_name", title: "<b> SELLER NAME </b>"}
              ,{ data: "buyer_name", title: "<b> BUYER NAME </b>"}
              ,{ data: "location_of_property", title: "<b> LOCATION OF PROPERTY </b>"}
              ,{ data: "actual_date_paid", title: "<b> ACTUAL DATE PAID </b>"}
              ,{ data: "remarks", title: "<b> REMARKS </b>"}
              ,{ data: "documents", title: "<b> DOCUMENTS </b>"}
            ],
            columnDefs:[
              { targets: [0], width: 50 },
              { targets: [1], width: 100 },
              { targets: [2], width: 100, searchable:false, orderable: true },
              { targets: [3], searchable:false, orderable: true },
              { targets: [4], width: 80, searchable:false, orderable: true },
              { targets: [5], width: 50, searchable:false, orderable: false },
              { targets: [6], width: 50, searchable:false, orderable: false,
                render : function (data, type, row, meta) {
                  return data.length;
                }
              }
            ]
          }); // (End Of) => dt_attached_document2.DataTable
          dt_attached_document2.columns.adjust().draw();
          dt_attached_document2.search('').columns().search('').clear().draw();
          let data = [
                {
                  'folder_name': "folder 1",
                  'seller_name': "Diosdado Marketor",
                  'buyer_name': "Marcelito Buhol",
                  'location_of_property': "Davao de Oro Beach",
                  'actual_date_paid': "10-22-2022",
                  'remarks': "remarkable conten for all!",
                  'documents': [
                        {
                          'document_id': 1
                        },
                        {
                          'document_id': 2
                        },
                        {
                          'document_id': 3
                        }
                    ]
                }
            ];
          dt_attached_document2.rows.add(data).draw(true);
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },



      init_data_table_attached_document:function () {
        try{
          dt_attached_document = $(table_name_attached_document).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[5,'asc']]
            ,columns:[
              { data: "folder.name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "prepared", title: "<b> DOCUMENT PREPARED </b>"}
              ,{ data: "bir", title: "<b> BIR </b>"}
              ,{ data: "actual", title: "<b> ACTUAL </b>"}
              ,{ data: "copies", title: "<b> COPIES </b>"}
              ,{ data: "remarks", title: "<b> REMARKS </b>"}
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
              { targets: [5],width: 80, searchable:false, orderable: false },
              { targets: [6],width: 170, visible: false, searchable: false, orderable: false,
                render: function (data, type, row, meta) { return moment(data).format('Y MMMM DD'); }
              },
              { targets: [7],width: 170, visible: false, searchable: false, orderable: false },
              { targets: [8],width: 170, visible: false, searchable: false, orderable: false }
            ]
          }); // (End Of) => dt_attached_document.DataTable
          dt_attached_document.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_attached_document:function(pData){
        dt_attached_document.search('').columns().search('').clear().draw();
        dt_attached_document.rows.add(pData).draw(true);
      },

      init_data_table_document_content:function () {
        try{
          dt_document_content = $(table_name_document_content).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[3,'asc']]
            ,columns:[
              { data: "prepared", title: "<b> DOCUMENT PREPARED </b>"}
              ,{ data: "bir", title: "<b> BIR </b>"}
              ,{ data: "actual", title: "<b> ACTUAL </b>"}
              ,{ data: "copies", title: "<b> COPIES </b>"}
              ,{ data: "remarks", title: "<b> REMARKS </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ],
            columnDefs:[
              { targets: [0], width: 500 },
              { targets: [1], width: 100, searchable:false, orderable: true },
              { targets: [2], width: 100, searchable:false, orderable: true },
              { targets: [3], width: 80, searchable:false, orderable: true },
              { targets: [4], width: 80, searchable:false, orderable: false },
              { targets: [5], width: 170, visible: false, searchable: false, orderable: false,
                render: function (data, type, row, meta) { return moment(data).format('Y MMMM DD'); }
              },
              { targets: [6],width: 170, visible: false, searchable: false, orderable: false },
              { targets: [7],width: 170, visible: false, searchable: false, orderable: false }
            ] 
          }); // (End Of) => dt_document_content.DataTable
          dt_document_content.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },

      fill_data_table_document_content:function(pData){
        dt_document_content.search('').columns().search('').clear().draw();
        dt_document_content.rows.add(pData).draw(true);
      }

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      ,init_modal_add_document_form:function(){
        jQuery("#div_add_document_modal_" + ObjectSuffix).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
        incoming_CRU.init_data_table_document_content();
      }

      // -------------------------------------------------------------------------------------
      // -- FOR CREATING DOCUMENT ------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      ,add_attached_document:function(){
        attached_document_locations.unshift({ "name": jQuery("#text_document_location_" + ObjectSuffix ).val() });
        attached_document_date = jQuery("#text_document_date_" + ObjectSuffix ).val();
        attached_documents_type = jQuery.parseJSON(jQuery("#text_document_type_" + ObjectSuffix ).val());
        attached_documents_content_type = jQuery("#text_document_content_type_" + ObjectSuffix ).val();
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
      }

      ,add_attached_document_content:function(){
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
      }

      ,save_CreateRU_data:function(){
        try{
          if(search_lookup==1){return;}
          search_lookup=1;
          if(xhr && xhr.readystate != 4) {xhr.abort();}
          MainApp.blockUI();
          xhr = $.ajax({
            type: "post",
            url: "{{url('/')}}/archive/transaction/incoming/store", 
            data: {
              _token: CSRF_token
              ,rr_number: rr_number
              ,rr_date: rr_date
              ,branch_code: branch_bchdept_code
              ,attached_documents: attached_documents
            },
            success:function(response){
              search_lookup=0;
              MainApp.unblockUI();

              if (response.success) {
                console.log(response.Message);
                console.log(response.data);
                // jQuery('#button_save_{{$ObjectSuffix}}').remove();
                MainApp.alertInfoBasic(response.Message);
              } else {
                MainApp.alertErrorBasic(response.Message);
              }
              // jQuery("#text_rr_number_" + ObjectSuffix ).val(rr_number);
              // jQuery("#text_rr_date_" + ObjectSuffix ).val(rr_date);
              // jQuery("#select_branch_code_" + ObjectSuffix ).val(branch_bchdept_code);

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
      }

      // -------------------------------------------------------------------------------------
      // -- FOR UPDATE -----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      ,get_data_for_update:function(){
        try{
          if(search_lookup==1){return;}
          search_lookup=1;
          if(xhr && xhr.readystate != 4) {xhr.abort();}
          MainApp.blockUI();
          xhr = $.ajax({
            type: "post",
            url: "{{url('/')}}/archive/transaction/incoming/update", 
            data: {
              _token: CSRF_token,
              incoming_id: 2
            },
            success:function(response){
              search_lookup=0;
              MainApp.unblockUI();
              incoming = response.data;
              console.log(response.Message);
              
              rr_number = incoming.rr_number;
              rr_date = moment(incoming.rr_date).format('MM/DD/YYYY');
              branch_bchdept_code = incoming.branch_code;

              incoming_CRU.fill_data_table_attached_document(response.data.documents);

              jQuery("#text_rr_number_" + ObjectSuffix ).val(rr_number);
              jQuery("#text_rr_date_" + ObjectSuffix ).val(rr_date);
              jQuery("#select_branch_code_" + ObjectSuffix ).val(branch_bchdept_code);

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
      }
      // -------------------------------------------------------------------------------------
      // -- GENERAL FUNCTION -----------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      ,validate_data:function(){
        branch_bchdept_code = $("#select_branch_code_" + ObjectSuffix).val().trim();
        rr_number = $("#text_rr_number_" + ObjectSuffix).val().trim();
        rr_date = moment($("#text_rr_date_" + ObjectSuffix).val().trim()).format('MM/DD/YYYY');
      },

      get_data: async function () {
        await axios("{{url('/')}}/legal/archive/transaction/store/tt001", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            _token: CSRF_token,
            query: `query{
              HO_Archive_Category_Main {
                code
                category
                Categories {
                  code
                  cat_item_code
                  cat_item_name
                }
              }
            }`
          })
        }).then(response => {
          console.log(response)
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>
<script type="text/javascript">
  incoming_CRU.init("{{ $ObjectSuffix }}","{{ csrf_token() }}");
  try{
    document.title = "{{ config('app.project_name') }} | Incoming Document Form ";
    jQuery("#hidden_page_load").val("incoming_CRU");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
