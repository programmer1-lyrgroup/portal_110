<?php
	$bday_max_date  =  new  \DateTime();
	date_sub($bday_max_date,date_interval_create_from_date_string("10 years"));
	$bday_max_date = date_format($bday_max_date,"m-d-Y");
	
	$date_hired_max_date  =  new  \DateTime();
	$date_hired_max_date = date_format($date_hired_max_date,"m-d-Y");
?>
<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>{{$form_title}}</mark></label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" class="btn btn-sm btn-danger mr-2"
				onclick="javascript:MainApp.setPage(this);"
				attr-href="{{url('/')}}/administration/employee">  
				<i class="flaticon2-back-1 icon-lg"></i> Back 
			</button>
			@if($write_access =='1')
			<button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
				<i class="la la-save icon-lg"></i> @if($FORM_MODE =="NEW") Save @else UPDATE @endif
			</button>
			@endif
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
		<form class="form" id="form_employee_entry_{{$ObjectSuffix}}">
			<div class="form-group row mb-4">
				<div class="col-lg-12 col-md-12">
					<span style="color:red;">All fields with (*) are required.</span>
					<hr class="mt-0 mb-2" />
					<div class="accordion accordion-solid accordion-svg-toggle" id="accordionPernalInformation_{{$ObjectSuffix}}">
						<div class="card">
							<div class="card-header">
								<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapsePernalInformation_{{$ObjectSuffix}}">
									<div class="card-label"><i class="fas fa-address-card icon-md"></i> Personal Information</div>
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
							<div class="collapse show" id="collapsePernalInformation_{{$ObjectSuffix}}" data-parent="#accordionPernalInformation_{{$ObjectSuffix}}">
								<div class="card-body">
									<div class="form-group row">
										<div class="col-lg-9 col-md-12">
											<div class="form-group row">
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label" for="text_fname_{{$ObjectSuffix}}">First Name <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="First Name" @if($write_access =='0') disabled="disabled" @endif maxlength="80" id="text_fname_{{$ObjectSuffix}}" name="text_fname_{{$ObjectSuffix}}" />
												</div>
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label"  for="text_mname_{{$ObjectSuffix}}">Middle Name <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Middle Name" @if($write_access =='0') disabled="disabled" @endif maxlength="80" id="text_mname_{{$ObjectSuffix}}" name="text_mname_{{$ObjectSuffix}}" />
												</div>
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label"  for="text_lname_{{$ObjectSuffix}}">Last Name <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Last Name" @if($write_access =='0') disabled="disabled" @endif maxlength="80" id="text_lname_{{$ObjectSuffix}}" name="text_lname_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label" for="text_bday_{{$ObjectSuffix}}">Date of Birth <span style="color:red;"> *</span></label>
													<div class="input-group">
														<input type="text" class="form-control" placeholder="Date of Birth" @if($write_access =='0') disabled="disabled" @endif value="{{$bday_max_date}}" id="text_bday_{{$ObjectSuffix}}" name="text_bday_{{$ObjectSuffix}}" />
														<div class="input-group-append">
															<span class="input-group-text">
																<i class="la la-calendar-check-o"></i>
															</span>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label" for="select_gender_{{$ObjectSuffix}}">Gender <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_gender_{{$ObjectSuffix}}" name="select_gender_{{$ObjectSuffix}}">
														<option value=""> -- Select Gender -- </option>
														<option value="F">FEMALE</option>
														<option value="M">MALE</option>
													</select>
												</div>
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label"  for="select_civil_status_{{$ObjectSuffix}}">Civil Status <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_civil_status_{{$ObjectSuffix}}" name="select_civil_status_{{$ObjectSuffix}}">
														<option value=""> -- Select Civil Status -- </option>
														<option value="S">SINGLE</option>
														<option value="M">MARRIED</option>
														<option value="SPD">SEPARATED</option>
														<option value="A">ANNULED</option>
														<option value="W">WIDOWED</option>
													</select>
												</div>
												<div class="col-lg-4 col-md-12">
													<label class="col-form-label" for="select_religion_{{$ObjectSuffix}}">Religion <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_religion_{{$ObjectSuffix}}" name="select_religion_{{$ObjectSuffix}}">
														<option value=""> -- Select Religion -- </option>
														<optgroup label='For new data'>
															<option value="Add New">ADD NEW</option>
														</optgroup>
														<optgroup label='Current List'>
															@foreach($rsReligion as  $row)
																<option value="{{$row->religion}}">{{$row->religion}}</option>
															@endforeach
														</optgroup>
													</select>
												</div>
											</div>
										</div>
										<div class="col-lg-3 col-md-12">
											<div class="form-group row" id="div_emp_photo_{{$ObjectSuffix}}">
												<div class="col-lg-12 col-md-12 text-center">
													<label class="col-form-label">Employee Photo</label>
													<div class="col-lg-12">
														<div class="image-input image-input-outline" id="emp_profile_avatar_{{$ObjectSuffix}}" style="background-color:#eeeeeea8;"> <!--  background-image:url({{ asset('media/users/blank.png') }}) -->
															@if($PHOTO_PATH_base64 == "")
																<div class="image-input-wrapper" style="background-image:url({{ asset('media/users/blank.png') }})"></div>
															@else
																<div class="image-input-wrapper" style="background-image:url(  {{$PHOTO_PATH_base64}} )"></div>
															@endif
															@if($write_access =='1')
																<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change Employee Photo">
																	<i class="fa fa-pen icon-sm text-muted"></i>
																	<input type="file" id="profile_avatar_{{$ObjectSuffix}}" name="profile_avatar_{{$ObjectSuffix}}" accept=".png, .jpg, .jpeg" />
																	<input type="hidden" id="profile_avatar_remove_{{$ObjectSuffix}}" name="profile_avatar_remove_{{$ObjectSuffix}}" />
																</label>
																<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel Employee Photo">
																	<i class="ki ki-bold-close icon-xs text-muted"></i>
																</span>
																<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="Remove Employee Photo">
																	<i class="ki ki-bold-close icon-xs text-muted"></i>
																</span>
															@endif
														</div>
														@if($write_access =='1')
														<span class="form-text text-muted">Allowed file types: png, jpg, jpeg.</span>
														<span class="form-text text-muted">
															<button type="button" id="button_emp_upload_{{$ObjectSuffix}}" disabled="disabled" class="btn btn-sm btn-outline-primary">
																<i class="fas fa-upload"></i> Upload Photo
															</button>
														</span>
														@endif
													</div>
												</div>
											</div>
										</div>
									</div>
								</div> <!-- div class="card-body" -->
							</div>
						</div> <!-- div class="card" -->
					</div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionPernalInformation_{{$ObjectSuffix}}" -->
				</div>
			</div>
			<div class="form-group row  mb-4">
				<div class="col-lg-6 col-md-12">
					<div class="form-group row  mb-4">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="accordion accordion-solid accordion-svg-toggle" id="accordionContactDetails_{{$ObjectSuffix}}">
								<div class="card">
									<div class="card-header">
										<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseContactDetails_{{$ObjectSuffix}}">
											<div class="card-label"><i class="fas fa-blender-phone icon-md"></i> Contact Details</div>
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
									<div class="collapse show" id="collapseContactDetails_{{$ObjectSuffix}}" data-parent="#accordionContactDetails_{{$ObjectSuffix}}">
										<div class="card-body">
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label" for="text_mobile_{{$ObjectSuffix}}">Mobile Number <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Mobile Number"  @if($write_access =='0') disabled="disabled" @endif maxlength="15" id="text_mobile_{{$ObjectSuffix}}" name="text_mobile_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label" for="text_telno_{{$ObjectSuffix}}">Telephone Number</label>
													<input type="text" class="form-control" placeholder="Telephone Number" @if($write_access =='0') disabled="disabled" @endif maxlength="20" id="text_telno_{{$ObjectSuffix}}" name="text_telno_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label" for="text_email_{{$ObjectSuffix}}">Email Address</label>
													<input type="email" class="form-control" placeholder="Email Address" @if($write_access =='0') disabled="disabled" @endif maxlength="100" id="text_email_{{$ObjectSuffix}}" name="text_email_{{$ObjectSuffix}}" />
												</div>
											</div>
										</div> <!-- div class="card-body" -->
									</div>
								</div> <!-- div class="card" -->
							</div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionContactDetails_{{$ObjectSuffix}}" -->
						</div>
					</div>
					<div class="form-group row mb-4">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="accordion accordion-solid accordion-svg-toggle" id="accordionEmployementStatus_{{$ObjectSuffix}}">
								<div class="card">
									<div class="card-header">
										<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseEmployementStatus_{{$ObjectSuffix}}">
											<div class="card-label"><i class="fas fa-blender-phone icon-md"></i> Employement Status</div>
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
									<div class="collapse show" id="collapseEmployementStatus_{{$ObjectSuffix}}" data-parent="#accordionEmployementStatus_{{$ObjectSuffix}}">
										<div class="card-body">
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label" for="text_date_hired_{{$ObjectSuffix}}">Date Hired <span style="color:red;"> *</span></label>
													<div class="input-group">
														<input type="text" class="form-control" placeholder="Date Hired" @if($write_access =='0') disabled="disabled" @endif value="{{$date_hired_max_date}}" id="text_date_hired_{{$ObjectSuffix}}" name="text_date_hired_{{$ObjectSuffix}}" />
														<div class="input-group-append">
															<span class="input-group-text">
																<i class="la la-calendar-check-o"></i>
															</span>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label"  for="select_position_{{$ObjectSuffix}}">Position <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_position_{{$ObjectSuffix}}" name="select_position_{{$ObjectSuffix}}">
														<option value=""> -- Select Position -- </option>
														@foreach($rsEmpPos as  $row)
															<option value="{{$row->EMPPOSCODE}}">{{$row->POSITION}}</option>
														@endforeach
													</select>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label"  for="select_employee_status_{{$ObjectSuffix}}">Employee Status <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_employee_status_{{$ObjectSuffix}}" name="select_employee_status_{{$ObjectSuffix}}">
														<option value=""> -- Select Employee Status -- </option>
														<option value="EST1">TRAINEE</option>
														<option value="EST2">CONTRACTUAL</option>
														<option value="EST3">PROBATIONARY</option>
														<option value="EST4">REGULAR</option>
														<option value="EST5">RESIGN</option>
														<option value="EST6">END OF CONTRACT</option>
														<option value="EST7">TERMINATED</option>
													</select>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-6 col-md-12">
													<label class="col-form-label"  for="select_department_{{$ObjectSuffix}}">Department <span style="color:red;"> *</span></label>
													<select class="form-control" data-width="100%" @if($write_access =='0') disabled="disabled" @endif id="select_department_{{$ObjectSuffix}}" name="select_department_{{$ObjectSuffix}}">
														<option value=""> -- Select Department -- </option>
														@foreach($rsDeptList as  $row)
															<option value="{{$row->DEPTCODE}}">{{$row->DEPARTMENT}}</option>
														@endforeach
													</select>
												</div>
											</div>
										</div> <!-- div class="card-body" -->
									</div>
								</div> <!-- div class="card" -->
							</div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionEmployementStatus_{{$ObjectSuffix}}" -->
						</div>	
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="accordion accordion-solid accordion-svg-toggle" id="accordionEmployeeAddress_{{$ObjectSuffix}}">
						<div class="card">
							<div class="card-header">
								<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseEmployeeAddress_{{$ObjectSuffix}}">
									<div class="card-label"><i class="fab fa-autoprefixer icon-md"></i> Address</div> 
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
							<div class="collapse show" id="collapseEmployeeAddress_{{$ObjectSuffix}}" data-parent="#accordionEmployeeAddress_{{$ObjectSuffix}}">
								<div class="card-body">
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<label class="col-form-label" for="text_add_region_{{$ObjectSuffix}}">Region <span style="color:red;"> *</span></label>
											@if($write_access =='1')
												<div class="input-group">
													<input type="text"  readonly="readonly" class="form-control form-control-solid"   placeholder="Region" id="text_add_region_{{$ObjectSuffix}}" name="text_add_region_{{$ObjectSuffix}}" />
													<div class="input-group-append">
														<button class="btn btn-secondary" id="button_modal_address_opener_{{$ObjectSuffix}}"  type="button">Go!</button>
													</div>
												</div>
											@else
												<input type="text"  readonly="readonly" class="form-control form-control-solid"   placeholder="Region" id="text_add_region_{{$ObjectSuffix}}" name="text_add_region_{{$ObjectSuffix}}" />
											@endif
										</div>
									</div>
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<label class="col-form-label" for="text_add_province_{{$ObjectSuffix}}">Province <span style="color:red;"> *</span></label>
											<input type="text" readonly="readonly" class="form-control form-control-solid" placeholder="Province" id="text_add_province_{{$ObjectSuffix}}" name="text_add_province_{{$ObjectSuffix}}" />
										</div>
									</div>
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<label class="col-form-label" for="text_add_city_town_{{$ObjectSuffix}}">City/Town <span style="color:red;"> *</span></label>
											<input type="text" readonly="readonly" class="form-control form-control-solid" placeholder="City/Town" id="text_add_city_town_{{$ObjectSuffix}}" name="text_add_city_town_{{$ObjectSuffix}}" />
										</div>
									</div>
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<label class="col-form-label" for="text_add_barangay_{{$ObjectSuffix}}">Barangay <span style="color:red;"> *</span></label>
											<input type="text" readonly="readonly" class="form-control form-control-solid"  placeholder="Barangay" id="text_add_barangay_{{$ObjectSuffix}}" name="text_add_barangay_{{$ObjectSuffix}}" />
										</div>
									</div>
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<label class="col-form-label" for="text_add_street_{{$ObjectSuffix}}">Street <span style="color:red;"> *</span></label>
											<input type="text" class="form-control" @if($write_access =='0') disabled="disabled" @endif placeholder="Street" maxlength="100" id="text_add_street_{{$ObjectSuffix}}" name="text_add_street_{{$ObjectSuffix}}" />
										</div>
									</div>
								</div> <!-- div class="card-body" -->
							</div>
						</div> <!-- div class="card" -->
					</div> <!-- div class="accordion accordion-solid accordion-svg-toggle" id="accordionEmployeeAddress_{{$ObjectSuffix}}" -->
				</div>
			</div>
			<input type="hidden" id="hidden_empid_{{$ObjectSuffix}}" value="" /> 
		</form>
	</div> <!-- div class="container"> -->
</div> <!-- div class="d-flex flex-column-fluid"> -->
<div class="modal fade" id="div_modal_new_religion_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header violet p-4">
                <h5 class="modal-title" id="h5_modal_title_{{$ObjectSuffix}}">New Regilion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
				<div class="form-group row p-0">
					<div class="col-lg-12">
						<label for="text_religion_{{$ObjectSuffix}}">New Regilion</label>
						<input type="text" class="form-control" placeholder="New Regilion" id="text_religion_{{$ObjectSuffix}}" maxlength="100" />
					</div>
				</div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close</button>
				<button type="button" class="btn btn-primary font-weight-bold" id="button_add_modal_new_religion_{{$ObjectSuffix}}"><i class="fas fa-plus-circle"></i> Add</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="div_modal_address_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" id="div_modal_document_address_{{$ObjectSuffix}}">
        <div class="modal-content">
            <div class="modal-header violet p-4">
                <h5 class="modal-title" id="h5_modal_title_{{$ObjectSuffix}}">List of Addresses</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
				<div class="form-group row mb-2">
					<div class="col-lg-5 col-md-12">
						<label class="col-form-label"  for="select_modal_address_region_{{$ObjectSuffix}}">Region</label>
						<select class="form-control" data-width="100%" id="select_modal_address_region_{{$ObjectSuffix}}">
							<option value=""> -- Select Region -- </option>
							@foreach($rsRegionAll as  $row)
								<option value="{{$row->code}}">{{$row->name}}</option>
							@endforeach
						</select>
					</div>
					<div class="col-lg-3 col-md-12">
						<label class="col-form-label"  for="text_modal_address_city_{{$ObjectSuffix}}">City/Town</label>
						<input type="text" class="form-control" placeholder="City/Town" maxlength="80" id="text_modal_address_city_{{$ObjectSuffix}}" />
					</div>
					<div class="col-lg-3 col-md-12">
						<label class="col-form-label"  for="text_modal_address_barangay_{{$ObjectSuffix}}">Barangay</label>
						<div class="input-group">
							<input type="text" class="form-control" placeholder="Barangay" maxlength="80" id="text_modal_address_barangay_{{$ObjectSuffix}}" />
							<div class="input-group-append">
								<button class="btn btn-secondary" id="button_modal_address_search_{{$ObjectSuffix}}"  type="button">Go!</button>
							</div>
						</div>
					</div>
				</div>
				<hr class="mt-2 mb-2" />
				<div class="form-group row mb-2">
					<div class="col-lg-12 col-md-12 p-0">
						<table class="table table-bordered table-hover table-checkable nowrap" style="width:100%" id="dt_geomas_phil_{{$ObjectSuffix}}">		
							<thead>
								<tr>
									<th style="width:180px;">PROVICE</th>
									<th style="width:180px;">CITY/TOWN</th>
									<th>BARANGAY</th>
									<th style="width:0px;">region_name</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close</button>
            </div>
        </div>
    </div>
</div>
<style>
	#dt_geomas_phil_{{$ObjectSuffix}} tbody tr.odd, #dt_geomas_phil_{{$ObjectSuffix}} tbody tr.even{
		cursor: pointer;
	}
	
	.image-input .image-input-wrapper{
		width: 200px !important;
		height: 200px !important;
	}
</style>
<script>
	"use strict";
	$( document ).ready(function() {
		// ********************************************************************
		// To Get multiple script
		// ********************************************************************
		$.when(
			$.getScript("{{url('/')}}/custom/js/in_house/admin/employee/form_entry_employee.js"),
			$.Deferred(function( deferred ){
				$( deferred.resolve );
			})
		).done(function(){
			let tmp_form_validation_config = 
			{
				text_fname_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The first name is required.'
						},
						stringLength:{
							min: 2,
							max: 80,
							message: 'The first name must be more than 2 and less than 80 characters long.'
						},
						regexp: {
							regexp: /^[a-zA-Z0-9_ ]+$/,
							message: 'The first name can only consist of alphabets, numbers, underscore and spaces.'
						}
					}
				},
				text_mname_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The middle name is required.'
						},
						stringLength:{
							min: 2,
							max: 80,
							message: 'The middle name must be more than 2 and less than 80 characters long.'
						},
						regexp: {
							regexp: /^[a-zA-Z0-9_ ]+$/,
							message: 'The middle name can only consist of alphabets, numbers, underscore and spaces.'
						}
					}
				},
				text_lname_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The last name is required.'
						},
						stringLength:{
							min: 2,
							max: 80,
							message: 'The last name must be more than 2 and less than 80 characters long.'
						},
						regexp: {
							regexp: /^[a-zA-Z0-9_ ]+$/,
							message: 'The last name can only consist of alphabets, numbers, underscore and spaces.'
						}
					}
				},
				select_gender_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Gender is required.'
						}
					}
				},
				select_civil_status_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Civil Status is required.'
						}
					}
				},
				select_religion_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Religion Status is required.'
						}
					}
				},
				text_bday_{{$ObjectSuffix}}:{
					validators:{
						notEmpty:{
							message: 'Date of Birth is required.'
						}
						,date:{
							max: '{{$bday_max_date}}', // Follow datetimepicker Set Format
							format: 'MM/DD/YYYY',
							message: 'The Date of Birth is not a valid.'
						}
					}
				},
				text_mobile_{{$ObjectSuffix}}:{
					validators:{
						notEmpty: {
							message: 'Mobile Number is required.'
						}
					}
				},
				text_email_{{$ObjectSuffix}}:{
					validators: {
						emailAddress: {
							message: 'The value is not a valid email address.'
						}
					}
				},
				text_add_region_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The Region is required.'
						}
					}
				},
				text_add_province_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The Province is required.'
						}
					}
				},
				text_add_city_town_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The City/Town is required.'
						}
					}
				},
				text_add_barangay_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The Barangay is required.'
						}
					}
				},
				text_add_street_{{$ObjectSuffix}}:{
					validators: {
						notEmpty: {
							message: 'The street is required.'
						},
						stringLength:{
							min: 2,
							max: 100,
							message: 'The street must be more than 2 and less than 100 characters long.'
						},
						regexp:{
							regexp: /^[a-zA-Z0-9#.*()@&_ -]+$/,
							message: 'The street can only consist of alphabets, numbers, underscore, spaces and other special characters <b><mark>. * ( ) @ & -</mark></b>.'
						}
					}
				},
				text_date_hired_{{$ObjectSuffix}}:{
					validators:{
						notEmpty:{
							message: 'Date Hired is required.'
						}
						,date:{
							max: '{{$date_hired_max_date}}', // Follow datetimepicker Set Format
							format: 'MM/DD/YYYY',
							message: 'The Date Hired is not a valid.'
						}
					}
				},
				select_position_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Employee position is required.'
						}
					}
				},
				select_employee_status_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Employee status is required.'
						}
					}
				},
				select_department_{{$ObjectSuffix}}:{
					validators: {
							notEmpty: {
							message: 'Employee department is required.'
						}
					}
				}
			}; // (End Of) => tmp_form_val_config
			
			let config = {
				csrf_token: "{{ csrf_token() }}"
				,object_suffix: "{{$ObjectSuffix}}"
				,form_validation_config: tmp_form_validation_config
				,form_mode: "{{$FORM_MODE}}"
				,base_url: "{{url('/')}}"
				,bday_max_date: "{{$bday_max_date}}"
				,date_hired_max_date: "{{$date_hired_max_date}}"
				,rs_data: <?php echo json_encode($rsData) ?>
				,rs_history: <?php echo json_encode($rsStatHis); ?>
			};
			
			emp_entry.init(config);
			try{
				document.title = "{{ config('app.project_name') }} | {{$form_title}}";
				jQuery("#hidden_page_load").val("employee_entry");
			}catch(e){MainApp.alertErrorBasic(e);}
		})
		.fail(function( jqxhr, settings, exception ) {
			MainApp.alertErrorBasic("Failed to load JavaScript resources.");
		});
		// ********************************************************************
		// (End Of) => To Get multiple script
		// ********************************************************************
	}); // (End Of) => $( document ).ready(function()

</script>