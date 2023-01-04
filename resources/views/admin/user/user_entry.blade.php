<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
    <head>
        <meta charset="utf-8"/>
        {{-- Title Section --}}
        <title>{{ config('app.project_name') }} | @yield('title', $page_title ?? '')</title>
		
        {{-- Meta Data --}}
        <meta name="description" content="@yield('page_description', $page_description ?? '')"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
		<meta name="csrf-token" content="{{ csrf_token() }}">
		
		
        {{-- Favicon --}}
        <link rel="shortcut icon" href="{{ asset( config('layout.resources.favicon') ) }}" />
		
		{{-- Fonts --}}
		{{ Metronic::getGoogleFontsInclude() }}
		
		{{-- Page Vendors datatables styles  --}}
		@foreach(config('layout.resources.css_vendor_jstree') as $style)
			<link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
		@endforeach
		
		{{-- Global Theme Styles (used by all pages) --}}
		@foreach(config('layout.resources.css') as $style)
			<link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
		@endforeach
		
		{{-- Global Theme Styles Main App  --}}
		@foreach(config('layout.resources.css_end_portion') as $style)
			<link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
		@endforeach
		
		{{-- Layout Themes (used by all pages) --}}
		@foreach (Metronic::initThemes() as $theme)
			<link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css"/>
		@endforeach

		{{-- Includable CSS --}}
		@yield('styles')
    </head>
	<body class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed page-loading">
		<div class="d-flex flex-column flex-root" id="div_root">
			<div class="d-flex flex-row flex-column-fluid page">
				<!--begin::Content-->
				<div class="content d-flex flex-column flex-column-fluid">
					<form class="form" id="form_user_entry_{{$ObjectSuffix}}">
						<div class="d-flex flex-column-fluid">
							<div class="container mt-2">
								<div class="accordion accordion-solid">
									<div class="card">
										<div class="card-header">
											<div class="card-title" style="background-color:#ffffff;">
												<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap p-0">
													<div class="d-flex align-items-center">
														<div class="card-label"><label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>{{$form_title}}</mark></label></div>
													</div>
													<!-- end::Info-->
													<!-- begin::Toolbar-->
													<div class="d-flex align-items-center flex-wrap mr-2">
														<button type="button" class="btn btn-sm btn-danger mr-2" id="button_close_{{$ObjectSuffix}}"><i class="fas fa-window-close icon-lg"></i> Close</button>
														<button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
															<i class="la la-save icon-lg"></i> Save
														</button>
													</div>
													<!-- end::Toolbar-->
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion accordion-solid accordion-svg-toggle" id="accordionRoleInformation_{{$ObjectSuffix}}">
									<div class="card">
										<div class="card-header">
											<div class="card-title pt-3 pb-3" data-toggle="collapse" data-target="#collapseUserInformation_{{$ObjectSuffix}}">
												<div class="card-label"><i class="fas fa-info-circle icon-md"></i> User Information</div>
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
										<div id="collapseUserInformation_{{$ObjectSuffix}}" class="collapse show" data-parent="#accordionRoleInformation_{{$ObjectSuffix}}">
											<div class="card-body">
												<div class="form-group row">
													<div class="col-lg-6 col-md-12">
														<div class="form-group row  mb-2">
															<div class="col-lg-12">
																<label for="text_emp_name_{{$ObjectSuffix}}">Employee Name <span style="color:red;"> *</span></label>
																<input type="hidden" id="hidden_user_id_{{$ObjectSuffix}}" value="{{$user_id}}" />
																<input type="hidden" id="hidden_emp_id_{{$ObjectSuffix}}" value="{{$emp_id}}" />
																@if($FORM_MODE == "NEW")
																	<div class="input-group">
																		<input type="text" class="form-control form-control-solid" placeholder="Employee Name"  name="text_emp_name_{{$ObjectSuffix}}" id="text_emp_name_{{$ObjectSuffix}}" readonly="readonly" />
																		<div class="input-group-append">
																			<button type="button" id="button_pick_employee_{{$ObjectSuffix}}" class="btn btn-primary" ><i class="fas fa-search icon-lg"></i></button>
																		</div>
																	</div>
																@else
																	<input type="text" class="form-control form-control-solid" placeholder="Employee Name" value="{{$employee_name}}"  name="text_emp_name_{{$ObjectSuffix}}" id="text_emp_name_{{$ObjectSuffix}}" readonly="readonly" />
																@endif
															</div>
														</div>
														<div class="form-group row mb-2">
															<div class="col-lg-12">
																<label for="text_email_{{$ObjectSuffix}}">Email Address</label>
																<input type="email" class="form-control form-control-solid" placeholder="Email Address" value="{{$email}}" name="text_email_{{$ObjectSuffix}}" id="text_email_{{$ObjectSuffix}}" readonly="readonly" />
															</div>
														</div>
														<div class="form-group row mb-2">
															<div class="col-lg-12">
																<label for="text_username_{{$ObjectSuffix}}">User Name <span style="color:red;"> *</span></label>
																<input type="username" @if($FORM_MODE == "UPDATE") class="form-control form-control-solid" readonly="readonly"  @else class="form-control" @endif placeholder="User Name" name="text_username_{{$ObjectSuffix}}"  value="{{$username}}" id="text_username_{{$ObjectSuffix}}" maxlength="20" />
															</div>
														</div>
														@if($FORM_MODE == "NEW")
														<div class="form-group row mb-2">
															<div class="col-lg-12">
																<label for="text_password_{{$ObjectSuffix}}">Defualt Password <span style="color:red;"> *</span></label>
																<input type="password" class="form-control" placeholder="Defualt Password" name="text_password_{{$ObjectSuffix}}" id="text_password_{{$ObjectSuffix}}" maxlength="60" />
															</div>
														</div>
														@endif
														<div class="form-group row mb-2">
															<div class="col-lg-12">
																<label for="select_dBranch_{{$ObjectSuffix}}">Designated Branch <span style="color:red;"> *</span></label>
																<select class="form-control" data-width="100%" id="select_dBranch_{{$ObjectSuffix}}" name="select_dBranch_{{$ObjectSuffix}}">
																	<option value=""> -- Select Designated Branch -- </option>
																	<?php
																		$OLD_BRANCHCATEGORY = '';
																		$LoopCnt_BRANCHCATEGORY  =  0;
																		$select_branch_option = '';
																		$selected = "";
																		foreach($rsBranch as  $row){
																			if( trim($row->BRANCHCODE) <> "ALL"){
																				if( trim($row->BRANCHCATEGORY) != $OLD_BRANCHCATEGORY ){
																					if($LoopCnt_BRANCHCATEGORY>0){
																						$select_branch_option .= "</optgroup>";
																					}
																					$select_branch_option .= "<optgroup label='". trim($row->BRANCHCATEGORY) ."'>";
																					$LoopCnt_BRANCHCATEGORY  =  $LoopCnt_BRANCHCATEGORY + 1;
																				}
																				
																				$selected = ($row->BRANCHCODE == $designated_branch_code)?" selected ":"";
																				$select_branch_option .= "<option value='". $row->BRANCHCODE . "'  " . $selected  .">" . $row->BRANCHNAME ."</option>";
																				$OLD_BRANCHCATEGORY = trim($row->BRANCHCATEGORY);
																			}
																		}
																		echo $select_branch_option;
																	?>
																</select>
															</div>
														</div>
													</div>
													<div class="col-lg-6 col-md-12">
														<div class="form-group row mb-2" id="div_emp_photo_{{$ObjectSuffix}}">
															<div class="col-lg-12 col-md-12 text-left">
																<div class="col-lg-12">
																	<div class="image-input image-input-outline" id="div_emp_photo_avatar_background_{{$ObjectSuffix}}" style="background-color:#eeeeeea8;">
																		@if($PHOTO_PATH_base64 == "")
																			<div id="div_emp_photo_avatar_{{$ObjectSuffix}}" class="image-input-wrapper" style="background-image:url({{ asset('media/users/blank.png') }})"></div>
																		@else
																			<div id="div_emp_photo_avatar_{{$ObjectSuffix}}" class="image-input-wrapper" style="background-image:url(  {{$PHOTO_PATH_base64}} )"></div>
																		@endif
																		<div id="div_emp_photo_spinner_{{$ObjectSuffix}}" class="spinner spinner-track spinner-danger spinner-right spinner-lg"></div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div> <!-- < div class="accordion accordion-solid accordion-svg-toggle" id="accordionRoleInformation_{{$ObjectSuffix}}"> -->
								
								<div class="accordion accordion-solid accordion-svg-toggle" id="accordionGenGroupTree_{{$ObjectSuffix}}">
									<div class="card">
										<div class="card-header">
											<div class="card-title pt-3 pb-3" data-toggle="collapse" data-target="#collapseGenGroupTree_{{$ObjectSuffix}}">
												<div class="card-label"><i class="fas fa-th-list icon-md"></i> User Role Access</div>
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
										<div id="collapseGenGroupTree_{{$ObjectSuffix}}" class="collapse show" data-parent="#accordionGenGroupTree_{{$ObjectSuffix}}">
											<div class="card-body">
												<div class="form-group row">
													<div class="col-lg-6 col-md-12 col-sm-12">
														<div id="div_GenGroupTree_{{$ObjectSuffix}}" class="tree-demo"></div>
													</div>
												 </div>
											</div>
										</div>
									</div>
								</div> <!--   < div class="accordion accordion-solid accordion-svg-toggle" id="accordionBranchAccessTree_{{$ObjectSuffix}}"> -->
								
								<div class="accordion accordion-solid accordion-svg-toggle" id="accordionBranchAccessTree_{{$ObjectSuffix}}">
									<div class="card">
										<div class="card-header">
											<div class="card-title pt-3 pb-3" data-toggle="collapse" data-target="#collapseBranchAccessTree_{{$ObjectSuffix}}">
												<div class="card-label"><i class="fas fa-list icon-md"></i> User Branch Access</div>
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
										<div id="collapseBranchAccessTree_{{$ObjectSuffix}}" class="collapse show" data-parent="#accordionBranchAccessTree_{{$ObjectSuffix}}">
											<div class="card-body">
												<div class="form-group row">
													<div class="col-lg-6 col-md-12 col-sm-12">
														<div id="div_BranchAccessTree_{{$ObjectSuffix}}" class="tree-demo"></div>
													</div>
												 </div>
											</div>
										</div>
									</div>
								</div> <!--   < div class="accordion accordion-solid accordion-svg-toggle" id="accordionBranchAccessTree_{{$ObjectSuffix}}"> -->
								
								
							</div> <!-- end < div class="container"> -->
						</div> <!--end:: < div class="d-flex flex-column-fluid"> -->
					</form>
				</div>
				<!--End::Content-->
			</div>
		</div>
		
		<div class="modal fade" id="div_modal_employee_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
		    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" id="div_modal_document_address_{{$ObjectSuffix}}">
		        <div class="modal-content">
		            <div class="modal-header violet p-4">
		                <h5 class="modal-title" id="h5_modal_title_{{$ObjectSuffix}}">List of Employee</h5>
		                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		                    <i aria-hidden="true" class="ki ki-close"></i>
		                </button>
		            </div>
		            <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
						<form autocomplete="off">
							<div class="form-group row mb-2">
								<div class="col-lg-5 col-md-12">
									<label class="col-form-label" for="text_modal_last_name_{{$ObjectSuffix}}">Last Name</label>
									<input type="text" autocomplete="off" class="form-control" placeholder="Last Name" maxlength="80" id="text_modal_last_name_{{$ObjectSuffix}}" />
								</div>
								<div class="col-lg-5 col-md-12">
									<label class="col-form-label" for="text_modal_first_name_{{$ObjectSuffix}}">First Name</label>
									<div class="input-group">
										<input type="text" autocomplete="off" class="form-control" placeholder="First Name" maxlength="80" id="text_modal_first_name_{{$ObjectSuffix}}" />
										<div class="input-group-append">
											<button class="btn btn-secondary" id="button_modal_employee_search_{{$ObjectSuffix}}"  type="button">Go!</button>
										</div>
									</div>
								</div>
							</div>
							<hr class="mt-2 mb-2" />
							<div class="form-group row mb-2">
								<div class="col-lg-12 col-md-12 p-0">
									<table class="table table-bordered table-hover table-checkable nowrap" style="width:100%" id="dt_employee_{{$ObjectSuffix}}">		
										<thead>
											<tr>	
												<th style="width:200px;">LAST NAME</th>
												<th style="width:200px;">FIRST NAME</th>
												<th style="width:200px;">MIDDLE NAME</th>
												<th>GENDER</th>
												<th style="width:0px;">EMP_ID</th>
												<th style="width:0px;">EMAIL</th>
												<th style="width:0px;">EMPLOYEENAME</th>
												<th style="width:0px;">PHOTO_PATH</th>
												<th style="width:0px;">user_id</th>
												<th style="width:0px;">user_avatar</th>
											</tr>
										</thead>
										<tbody>
										</tbody>
									</table>
								</div>
							</div>
						</form>
		            </div>
		            <div class="modal-footer p-3">
		                <button type="button" class="btn btn-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close</button>
		            </div>
		        </div>
		    </div>
		</div>
    </body>
	<style>
		.image-input .image-input-wrapper{
			width: 200px !important;
			height: 200px !important;
		}
		
		#div_modal_employee_{{$ObjectSuffix}} tbody tr.odd, #div_modal_employee_{{$ObjectSuffix}} tbody tr.even{
			cursor: pointer;
		}
	</style>
	{{-- Global Config (global config for global JS scripts) --}}
	<script>
		var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) !!};
	</script>
	<script>
		var global_xhr;
		var global_err_msg = [];
		var global_err_msg_cnt = 0;
	
		var popup_windows =	[];
		var popup_windows_cnt=0;
		var HOST_URL = "{{ route('public_index') }}";
		var PORJECT_NAME = "{{ config('app.project_name') }}";
	</script>
	
	{{-- Global Theme JS Bundle (used by all pages)  --}}
	@foreach(config('layout.resources.js') as $script)
		<script src="{{ asset($script) }}" type="text/javascript"></script>
	@endforeach
	
	{{-- Global Theme JS jsTree  --}}
	@foreach(config('layout.resources.js_jstree') as $script)
		<script src="{{ asset($script) }}" type="text/javascript"></script>
	@endforeach
	
	{{-- Global Theme JS Datatables  --}}
	@foreach(config('layout.resources.js_datatables') as $script)
		<script src="{{ asset($script) }}" type="text/javascript"></script>
	@endforeach
	
	{{-- Global Theme JS Main App  --}}
	@foreach(config('layout.resources.js_end_portion') as $script)
		<script src="{{ asset($script) }}" type="text/javascript"></script>
	@endforeach
	<script>
		"use strict";
		var user_id = "";
		
		var index_user_entry = function(){
			// ----------------------------------------------------------------------------------------------
			// -- Namespace Global Variable
			// ----------------------------------------------------------------------------------------------
			var xhr;
			var request_lookup = 0;
			var ObjectSuffix;
			var CSRF_token;
			var dt_employee;
			var table_name;
			var $toastlast;
			var search_lookup_employee = 0;
			
			var TBLRow_IDX_LAST_NAME = 0, TBLRow_IDX_FIRST_NAME = 1, TBLRow_IDX_MIDDLE_NAME = 2, TBLRow_IDX_GENDER = 3, TBLRow_IDX_EMP_ID = 4;
			var TBLRow_IDX_EMAIL = 5, TBLRow_IDX_EMPLOYEENAME = 6, TBLRow_IDX_PHOTO_PATH = 7, TBLRow_IDX_USER_ID = 8, TBLRow_IDX_USER_AVATAR = 9;
			// ----------------------------------------------------------------------------------------------
			// -- (End of) Namespace Global Variable
			// ----------------------------------------------------------------------------------------------
			var _initFormValidationThenSubmit = function(){
				const submitButton = document.getElementById('button_save_{{$ObjectSuffix}}');
				const entryForm = document.getElementById('form_user_entry_{{$ObjectSuffix}}');
				const fv = FormValidation.formValidation(entryForm,{
					fields:{
						text_emp_name_{{$ObjectSuffix}}:{
							validators: {
								notEmpty: {
									message: 'The Employee Name is required.'
								}
							}
						},
						text_username_{{$ObjectSuffix}}:{
							validators: {
								notEmpty: {
									message: 'The User Name is required.'
								},
								stringLength:{
									min: 3,
									max: 20,
									message: 'The User Name must be more than 3 and less than 20 characters long.'
								},
								regexp: {
									regexp: /^[a-zA-Z0-9]+$/,
									message: 'The User Name can only consist of alphabets and numbers.'
								}
							}
						},
						text_password_{{$ObjectSuffix}}:{
							validators: {
								notEmpty: {
									message: 'The Defualt Password is required.'
								}
								,regexp: {
									regexp: /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[$@#_-]).{6,20}$/ 
									,message: 'The defualt password criteria [ 6 to 20 characters which contain at least one numeric digit, one uppercase and one lowercase letter].'
								}
							}
						},
						select_dBranch_{{$ObjectSuffix}}:{
						    validators: {
							     notEmpty: {
									message: 'Designated Branch is required.'
							     }
						    }
					   },
					}, // (End Of) => fields:
					plugins:{
						trigger: new FormValidation.plugins.Trigger(),
						// Bootstrap Framework Integration
					    bootstrap: new FormValidation.plugins.Bootstrap(),
					},
				}).on('core.form.validating', function(){
					 //Do nothing for now
				});
			
				jQuery("#select_dBranch_{{$ObjectSuffix}}").select2({
					placeholder: "Select an option",
					allowClear: true
				}).on('change.select2', function(){
					var objID = "";
					try{objID =  $(this)[0].id;}catch(e){objID = ""}
					if(objID !=""){
			            // Revalidate the select field
			            fv.revalidateField(objID);
					}
				});
				
				/**************************************************************/
				/** Submit Button Handler			                         ****/
				/**************************************************************/
				jQuery("#button_save_{{$ObjectSuffix}}").click(function(e){
					try{
						index_user_entry.hide_toastr_error();
						fv.validate().then(function(status){
							if(status === 'Valid'){
								var RoleAccess = getRoleAccess();
								if(RoleAccess.length<=0){
									index_user_entry.show_toastr_error("Error","User Role Access is empty, please check!");
									return false;
								}
								
								var BranchAccess = getBranchAccess();
								if(BranchAccess.length<=0){
									index_user_entry.show_toastr_error("Error","User Branch Access is empty, please check!");
									return false;
								}
								
								submit_form(RoleAccess,BranchAccess);
							}else{
								MainApp.alertErrorBasic("You have some form errors, please check!");
								index_user_entry.show_toastr_error("Error","You have some form errors, please check!");
							}
						}); // (End Of) =>  fv.validate().then(function(status)
					}catch(e){
						index_user_entry.show_toastr_error("Error",e);
					}
				}); // (End Of) => jQuery("#button_save_{{$ObjectSuffix}}").click(function(e)
				
				function getRoleAccess(){
					var items = jQuery("#div_GenGroupTree_{{$ObjectSuffix}}").jstree("get_selected",true);
					var RoleAccess=	[];
					$.each(eval(items), function (obj, val){
						RoleAccess.push({"GROLECODE": val.id});
					}); // close for $.each(eval(items), function (obj, val){
					return RoleAccess;
				} // (End Of) => function getRoleAccess()
				
				function getBranchAccess(){
					var items = jQuery("#div_BranchAccessTree_{{$ObjectSuffix}}").jstree("get_selected",true);
					var BranchAccess =	[];
					$.each(eval(items), function (obj, val){
						BranchAccess.push({"BCH_CODE": val.id});
					}); // close for $.each(eval(items), function (obj, val){
					return BranchAccess;
				} // (End Of) => function getBranchAccess()
				
				function submit_form(pRoleAccess, pBranchAccess){
					if(request_lookup == 1){
						MainApp.alertErrorBasic("Your request is being process, please wait!");
						index_user_entry.show_toastr_error("Error","Your request is being process, please wait!");
						return;
					}
					request_lookup = 1;
					if(xhr && xhr.readystate != 4){xhr.abort();}
					var ajax_url="";
					if("{{$FORM_MODE}}"=="NEW"){
						ajax_url = "{{url('/')}}/administration/user/new";
					}else{
						ajax_url = "{{url('/')}}/administration/user/update";
					}
					MainApp.blockUI();
					
					xhr = $.ajax({
						type: "post",
						url: ajax_url, 
						data:{
							_token: "{{ csrf_token() }}"
							,FORM_MODE: "{{$FORM_MODE}}"
							,user_id:jQuery('#hidden_user_id_{{$ObjectSuffix}}').val()
							,emp_id: jQuery('#hidden_emp_id_{{$ObjectSuffix}}').val()
							,username: jQuery('#text_username_{{$ObjectSuffix}}').val()
							,password: jQuery('#text_password_{{$ObjectSuffix}}').val()
							,designated_branch: jQuery('#select_dBranch_{{$ObjectSuffix}}').val()
							,role_access: JSON.stringify(pRoleAccess)
							,branch_access: JSON.stringify(pBranchAccess)
						},success:function(response){
							MainApp.unblockUI();
							request_lookup = 0;
							if(response.Level == "Granted"){
								jQuery('#button_save_{{$ObjectSuffix}}').remove();
								MainApp.alertInfoBasic(response.Message);
							}else{
								MainApp.alertErrorBasic(response.Message);
								index_user_entry.show_toastr_error("Error",response.Message);
							}
						},error: function(xhr, exception,errorThrown){
							var msg = '';
							if(xhr.status === 0){
								msg = 'Not connected.\n Verify your Network.';
							}else if (xhr.status == 404) {
								msg = get_ajax_error_page(xhr.status);
							}else if (xhr.status == 500) {
								msg =  'Internal Server Error [500].';
							}else if (exception === 'parsererror') {
								msg = 'Requested JSON parse failed.';
							}else if (exception === 'timeout') {
								msg = 'Time out error.';
							}else if (exception === 'abort') {
								msg = 'Ajax request aborted.';
							}else{
								msg = 'Uncaught Error.\n' + xhr.responseText;
							}
							request_lookup = 0;
							MainApp.unblockUI();
							MainApp.alertErrorBasic(msg);
							index_user_entry.show_toastr_error("Error",msg);
						}
					});
				} // (End Of) => function submit_form()
				
				/**************************************************************/
				/** (End OF) =>  Submit Button Handler			         ****/
				/**************************************************************/
			} // (End Of) => var _initFormValidationThenSubmit = function()
			
			var _search_employee = function(){
				if(search_lookup_employee==1){return;}
				var first_name = $('#text_modal_first_name_{{$ObjectSuffix}}').val().trim();
				var last_name = $('#text_modal_last_name_{{$ObjectSuffix}}').val().trim();
				if(first_name == "" && last_name =="" ){
					MainApp.alertErrorBasic("Fisrt name or last name  is missing!","input_text",$('#text_modal_first_name_{{$ObjectSuffix}}'));
					return;
				}
				
				if(first_name.length<=1 && first_name !=""){
					MainApp.alertErrorBasic("Fisrt name requires at least two (2) characters!","input_text",$('#text_modal_first_name_{{$ObjectSuffix}}'));
					return;
				}
				
				if(last_name.length<=1 && last_name !=""){
					MainApp.alertErrorBasic("Last name requires at least two (2) characters!","input_text",$('#text_modal_last_name_{{$ObjectSuffix}}'));
					return;
				}
				
				search_lookup_employee=1;
				if(xhr && xhr.readystate != 4){xhr.abort();}
				// Display LoadingOverlay
				jQuery("#div_modal_employee_{{$ObjectSuffix}}").LoadingOverlay("show"); 
				xhr = $.ajax({
					type: "post",
					url: "{{url('/')}}/administration/employee/search/4/modal", 
					data: {
						_token: "{{ csrf_token() }}"
						, first_name: first_name
						, last_name: last_name
					},
					success:function(response){
						jQuery("#div_modal_employee_{{$ObjectSuffix}}").LoadingOverlay("hide"); 
						search_lookup_employee=0;
						
						index_user_entry.fill_data_to_dt_employee(response.rs);
						jQuery("#button_modal_employee_search_{{$ObjectSuffix}}").focus();
						jQuery("#text_modal_last_name_{{$ObjectSuffix}}").focus();
					}
					,error: function(xhr, exception,errorThrown){
						var msg = '';
						search_lookup_employee=0;
						if (xhr.status === 0) {
							msg = 'Not connected.\n Verify your Network.';
						} else if (xhr.status == 404) {
							msg = 'Requested page not found. [404]';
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
						jQuery("#div_modal_employee_{{$ObjectSuffix}}").LoadingOverlay("hide"); 
						MainApp.alertErrorBasic(msg);
					}
				}); // end of  xhr = $.ajax({ 
			} // (End Of) => var _max_search_employee = function()
			
			return{
				init:function(pObjectSuffix,pCSRF_token){
					ObjectSuffix = pObjectSuffix;
					CSRF_token = pCSRF_token;
					table_name = "#dt_employee_{{$ObjectSuffix}}";
					jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
					
					toastr.options = {
					  "closeButton": true,
					  "debug": false,
					  "newestOnTop": true,
					  "progressBar": true,
					  "positionClass": "toast-top-full-width",
					  "preventDuplicates": true,
					  "onclick": null,
					  "showDuration": 800, 
					  "hideDuration": 500,
					  "timeOut": (1000 * 100),
					  "extendedTimeOut": (1000 * 10),
					  "showEasing": "swing",
					  "hideEasing": "linear",
					  "showMethod": "fadeIn",
					  "hideMethod": "fadeOut"
					};
					
					index_user_entry.hide_toastr_error();
					
					jQuery("#button_close_{{$ObjectSuffix}}").click(function(e){
						e.preventDefault();
						self.close();
					});
					
					_initFormValidationThenSubmit();
					index_user_entry.init_ModalEmployee();
					index_user_entry.init_GenGroupTreeView();
					index_user_entry.init_BranchAccessTree();
					
					index_user_entry.init_dt_employee();
				} // End of init:function(pObjectSuffix,pCSRF_token)
				
		
				,hide_toastr_error:function(){
					try{toastr.clear($toastlast);}catch(e){console.log(e);}
					try{toastr.clear();}catch(e){console.log(e);}
				} // (End Of) => hide_toastr_error:function()
				
				,show_toastr_error:function(pTitle, pMessage){
					$toastlast = toastr["error"]("", "");
					try{toastr.clear($toastlast);}catch(e){console.log(e);}
					try{toastr.clear();}catch(e){console.log(e);}
					
					setTimeout(
						function(){
							$toastlast = toastr["error"](pMessage, pTitle); // Wire up an event handler to a button in the toast, if it exists
						}
					,200);
				} // (End Of) => show_toastr_error:function(pTitle, pMessage)
				
				,fill_data_to_dt_employee:function(rs){
					 dt_employee
						 .search( '' )
						 .columns().search( '' )
						 .clear()
						 .draw();
					dt_employee.rows.add( rs ).draw( true );
					dt_employee.columns.adjust().draw();
				} // (End Of) => fill_data_to_dt_employee:function(rs)
				
				,init_get_emp_photo:function(userid,filename,dt_uuid){
					if(filename == ""){
						var photo_url = "{{ asset('media/users/blank.png') }}";
						jQuery("#div_emp_photo_avatar_{{$ObjectSuffix}}").css('background-image', 'url(' + photo_url + ')');
						jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
					}else{
						try{
							jQuery.ajax({
								type: "post",
								url: "{{url('/')}}/administration/employee/get/photo", 
								data: {
								    _token: "{{ csrf_token() }}"
									,userid:userid
									,filename:filename
									,dt_uuid:dt_uuid
								},
								success:function(response){
									if(response.Level == "Granted"){
										let photo_url = "{{url('/')}}/tmp/images/" + response.image_path;
										jQuery("#div_emp_photo_avatar_{{$ObjectSuffix}}").css('background-image', 'url(' + photo_url + ')');
										jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
									}else{
										jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
										MainApp.alertErrorBasic(response.Message);
									}
								},error: function(xhr, exception,errorThrown){
									search_lookup=0;
									let msg = '';
									if(xhr.status === 0){
										msg = 'Not connected.\n Verify your Network.';
									}else if(xhr.status == 404){
										msg = "Page not found!";
									}else if(xhr.status == 500){
										msg =  'Internal Server Error [500].';
									}else if(exception === 'parsererror'){
										msg = 'Requested JSON parse failed.';
									}else if(exception === 'timeout'){
										msg = 'Time out error.';
									}else if(exception === 'abort'){
										msg = 'Ajax request aborted.';
									}else{
										msg = 'Uncaught Error.\n' + xhr.responseText;
									}
									jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
									MainApp.alertErrorBasic(msg);
								}
							}); // end of  xhr = $.ajax(
						}catch(e){
							MainApp.unblockUI();
							MainApp.alertErrorBasic(e);
						}
					}
				} // (End Of) => init_get_emp_photo:function(userid,filename,dt_uuid)
				
				,init_dt_employee:function(){
					try{
						dt_employee = $(table_name).DataTable({
							responsive: false
							,Destroy: true
							,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
							,"order": [[TBLRow_IDX_LAST_NAME,'asc'], [TBLRow_IDX_FIRST_NAME,'asc']]
							,columns:[
								{ data: "LASTNAME", title: "<b>LAST NAME</b>"}
								,{ data: "FIRSTNAME", title: "<b>FIRST NAME</b>"}
								,{ data: "MIDDLENAME", title: "<b>MIDDLE NAME</b>"}
								,{ data: "GENDER", title: "<b>GENDER</b>"}
								,{ data: "EMPID", title: "<b>EMP_ID</b>"}
								,{ data: "EMAIL", title: "<b>EMAIL</b>"}
								,{ data: "EMPLOYEENAME", title: "<b>EMPLOYEENAME</b>"}
								,{ data: "PHOTO_PATH", title: "<b>PHOTO_PATH</b>"}
								,{ data: "user_id", title: "<b>user_id</b>"}
								,{ data: "user_avatar", title: "<b>user_avatar</b>"}
							]
							,columnDefs:[
								{ targets: [TBLRow_IDX_LAST_NAME],width: 200}
								,{ targets: [TBLRow_IDX_FIRST_NAME],width: 200}
								,{ targets: [TBLRow_IDX_MIDDLE_NAME],width: 200}
								,{ targets: [TBLRow_IDX_GENDER],width: 150}
								,{ targets: [TBLRow_IDX_EMP_ID, TBLRow_IDX_EMAIL, TBLRow_IDX_EMPLOYEENAME, TBLRow_IDX_PHOTO_PATH,TBLRow_IDX_USER_ID,TBLRow_IDX_USER_AVATAR],width: 0,searchable:false,orderable: false,class:"hide_column"}
							]
						}); // (End Of) => dt_employee.DataTable
						dt_employee.columns.adjust().draw();
						 
						let list_wrapper = $(table_name + "_wrapper");
						let div_row = $(list_wrapper).children();
						try{$(div_row[0]).attr("style", "margin-left:0px");}catch(e){}
						try{$(div_row[1]).attr("style", "margin-left:0px;overflow:auto;height:400px;");}catch(e){}
						try{$(div_row[2]).attr("style", "margin-left:0px");}catch(e){}
						try{$('select',div_row[0]).attr("disabled", "disabled"); }catch(e){}
						try{$(table_name + "_length").hide(); }catch(e){}
					}catch(e){
						MainApp.alertErrorBasic(e);
					}
				} // (End Of) => init_dt_employee:function()
				
				,init_ModalEmployee:function(){
					jQuery("#div_modal_employee_{{$ObjectSuffix}}").modal(
						{
						  backdrop:"static"
						  ,keyboard:true
						  ,focus:true
						  ,show:false
						}
					);
					
					jQuery("#button_pick_employee_{{$ObjectSuffix}}").click(function(e){
						e.preventDefault();
						jQuery("#text_modal_first_name_{{$ObjectSuffix}}").val("");
						jQuery("#text_modal_last_name_{{$ObjectSuffix}}").val("");
						jQuery("#div_modal_employee_{{$ObjectSuffix}}").modal('toggle');
						setTimeout(function(){ jQuery("#text_modal_last_name_{{$ObjectSuffix}}").focus(); }, 500);
					});
					
					jQuery("#button_modal_employee_search_{{$ObjectSuffix}}").click(function(e){
						e.preventDefault();
						try{ _search_employee(); } catch(e){ MainApp.alertErrorBasic(e); }
					}); // (End Of)=>jQuery("#button_modal_employee_search_{{$ObjectSuffix}}").click(function(e)
					
					
					$("#text_modal_first_name_{{$ObjectSuffix}}, #text_modal_last_name_{{$ObjectSuffix}}").keypress(function(e){
						if(e.keyCode == 13){
							e.preventDefault();
							try{ _search_employee(); } catch(e){ MainApp.alertErrorBasic(e); }
						}
					}); // (End Of) => $("#text_modal_first_name_{{$ObjectSuffix}}, #text_modal_last_name_{{$ObjectSuffix}}").keypress(function(e)
					
					
					$(table_name).on('dblclick', 'tbody tr', function(e){
						e.preventDefault();
						try{
							var jqTds =  $('>td',  $(this));
							if(jqTds[0].className != "dataTables_empty"){
								$("#hidden_emp_id_{{$ObjectSuffix}}").val(jqTds[TBLRow_IDX_EMP_ID].innerText.trim());
								$("#text_email_{{$ObjectSuffix}}").val(jqTds[TBLRow_IDX_EMAIL].innerText.trim());
								$("#text_emp_name_{{$ObjectSuffix}}").val(jqTds[TBLRow_IDX_EMPLOYEENAME].innerText.trim());
								jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").show();
								jQuery("#div_emp_photo_avatar_{{$ObjectSuffix}}").css('background-image', 'url({{asset("media/users/blank.png")}} )'); 
								index_user_entry.init_get_emp_photo(jqTds[TBLRow_IDX_USER_ID].innerText.trim(),jqTds[TBLRow_IDX_USER_AVATAR].innerText.trim(),'-1');
								jQuery("#div_modal_employee_{{$ObjectSuffix}}").modal('hide');
							}else{
								jQuery("#div_emp_photo_spinner_{{$ObjectSuffix}}").hide();
							}
						}catch(e){
							MainApp.alertErrorBasic(e);
						}
				 	});	 // (Close for) => $(table_name).on('dblclick', 'tbody tr', function(e)
					
					
				} // (End Of) => init_ModalEmployee:function()
				
				,init_GenGroupTreeView:function(){
					var rsGenGrp = <?php echo json_encode($rsGenGrp); ?>;  
					var jTreeData=[];
					
					jQuery.each(eval(rsGenGrp), function(obj, val){
						jTreeData.push(
							{
								"id": val.GROLECODE
								,"parent":val.PARENTCODE
								,"text":val.ROLENAME
								,"icon":val.CLASS_ICON
								,'state':{'opened':true, "selected":(val.SELECTED==1?true:false) }
							}
						);
					}); // (End Of) => $.each(eval(rsGenGrp), function (obj, val)
					
					jQuery('#div_GenGroupTree_{{$ObjectSuffix}}').jstree({
						"plugins":["wholerow", "checkbox", "types"],
						"core":{
							 "themes":{
								 "responsive": false
							 },
							 "data": jTreeData  // (End Of) => "data": [{
						},
						"types":{
							 "default":{
								 "icon": "fa fa-folder text-warning"
							 },
							 "file":{
								 "icon": "fa fa-file  text-warning"
							 }
						}
					});
				} // (End Of) => init_GenGroupTreeView:function()
				
				,init_BranchAccessTree:function(){
					var rsBranchList = <?php echo json_encode($rsBranchList); ?>;  
					var jTreeData=[];
					
					// PARENTCODE, BRANCHCODE, BRANCHNAME, CLASS_ICON, SELECTED
					jQuery.each(eval(rsBranchList), function(obj, val){
						jTreeData.push(
							{
								"id": val.BRANCHCODE
								,"parent":val.PARENTCODE
								,"text":val.BRANCHNAME
								,"icon":val.CLASS_ICON
								,'state':{'opened':true, "selected":(val.SELECTED==1?true:false) }
							}
						);
					}); // (End Of) => $.each(eval(rsBranchList), function (obj, val)
					
					jQuery('#div_BranchAccessTree_{{$ObjectSuffix}}').jstree({
						"plugins": ["wholerow", "checkbox", "types"],
						"core": {
							 "themes": {
								 "responsive": false
							 },
							 "data": jTreeData  // (End Of) => "data": [{
						},
						"types": {
							 "default": {
								 "icon": "fa fa-folder text-warning"
							 },
							 "file": {
								 "icon": "fa fa-file  text-warning"
							 }
						}
					});
				} // (End Of) => init_BranchAccessTree:function()
				
			}; // (End Of) => return
		}(); // End of var index_user_entry = function()
		
		//URL: https://developer.mozilla.org/en-US/docs/Web/API/WindowEventHandlers/onbeforeunload
		window.addEventListener('beforeunload', function(e){
			// Cancel the event
			e.preventDefault(); // If you prevent default behavior in Mozilla Firefox prompt will always be shown
			
			// Chrome requires returnValue to be set
			try{
				window.opener.index_user.force_update_display_and_data(user_id);
				
				delete e['returnValue'];
			}catch(e){
				alert(e);
			}
		});
		
		jQuery(document).ready(function(){
			index_user_entry.init("{{$ObjectSuffix}}","{{ csrf_token() }}");	
			try{
				document.title = "{{ config('app.project_name') }} | User Management Entry Form";
				jQuery("#hidden_page_load").val("user_management_entry");
			}catch(e){MainApp.alertErrorBasic(e);}
		}); // (End Of) => jQuery(document).ready(function()
	</script>
</html>