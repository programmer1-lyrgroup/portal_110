<?php
$username = "";  $email= ""; $LASTNAME= ""; $FIRSTNAME= ""; $MOBILENO= ""; $designated_branch="";  
foreach($rsUser as $row){
	$username = $row->username;
	$email	= $row->email; 
	$LASTNAME = $row->LASTNAME;  
	$FIRSTNAME	= $row->FIRSTNAME;
	$MOBILENO	= $row->MOBILENO;
	$designated_branch	= $row->designated_branch;
	break;
}
?>
<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>My Profile</mark></label>
		</div>
		<!--end::Info-->
	</div>				
</div>
<!--begin::Card body-->
<div class="d-flex flex-column-fluid">
	<div class="container">
		<form class="form" id="form_my_profile_{{$ObjectSuffix}}">
			<div class="form-group row mb-4">
				<div class="col-lg-12 col-md-12">
					<div class="card card-custom">
					<!--begin::Card header-->
					<div class="card-header card-header-tabs-line nav-tabs-line-3x">
						<!--begin::Toolbar-->
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<!--begin::Item-->
								<li class="nav-item mr-3">
									<a class="nav-link active" data-toggle="tab" href="#tab_profile_{{$ObjectSuffix}}">
										<span class="nav-icon">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24" />
														<path d="M12.9336061,16.072447 L19.36,10.9564761 L19.5181585,10.8312381 C20.1676248,10.3169571 20.2772143,9.3735535 19.7629333,8.72408713 C19.6917232,8.63415859 19.6104327,8.55269514 19.5206557,8.48129411 L12.9336854,3.24257445 C12.3871201,2.80788259 11.6128799,2.80788259 11.0663146,3.24257445 L4.47482784,8.48488609 C3.82645598,9.00054628 3.71887192,9.94418071 4.23453211,10.5925526 C4.30500305,10.6811601 4.38527899,10.7615046 4.47382636,10.8320511 L4.63,10.9564761 L11.0659024,16.0730648 C11.6126744,16.5077525 12.3871218,16.5074963 12.9336061,16.072447 Z" fill="#000000" fill-rule="nonzero" />
														<path d="M11.0563554,18.6706981 L5.33593024,14.122919 C4.94553994,13.8125559 4.37746707,13.8774308 4.06710397,14.2678211 C4.06471678,14.2708238 4.06234874,14.2738418 4.06,14.2768747 L4.06,14.2768747 C3.75257288,14.6738539 3.82516916,15.244888 4.22214834,15.5523151 C4.22358765,15.5534297 4.2250303,15.55454 4.22647627,15.555646 L11.0872776,20.8031356 C11.6250734,21.2144692 12.371757,21.2145375 12.909628,20.8033023 L19.7677785,15.559828 C20.1693192,15.2528257 20.2459576,14.6784381 19.9389553,14.2768974 C19.9376429,14.2751809 19.9363245,14.2734691 19.935,14.2717619 L19.935,14.2717619 C19.6266937,13.8743807 19.0546209,13.8021712 18.6572397,14.1104775 C18.654352,14.112718 18.6514778,14.1149757 18.6486172,14.1172508 L12.9235044,18.6705218 C12.377022,19.1051477 11.6029199,19.1052208 11.0563554,18.6706981 Z" fill="#000000" opacity="0.3" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="nav-text font-size-lg">Profile</span>
									</a>
								</li>
								<!--end::Item-->
								<!--begin::Item-->
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#tab_account_{{$ObjectSuffix}}">
										<span class="nav-icon">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24" />
														<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
														<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="nav-text font-size-lg">Account</span>
									</a>
								</li>
								<!--end::Item-->
							</ul>
						</div>
						<!--end::Toolbar-->
					</div>
					<!--end::Card header-->
						<div class="card-body">
							<div class="tab-content">
								<!--begin::Tab-->
								<div class="tab-pane show active px-7" id="tab_profile_{{$ObjectSuffix}}" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-2"></div>
										<div class="col-xl-7 my-2">
											<!--begin::Row-->
											<div class="row">
												<label class="col-3"></label>
												<div class="col-9">
													<h6 class="text-dark font-weight-bold mb-10">User Info:</h6>
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Avatar</label>
												<div class="col-9">
													<div class="image-input image-input-outline" id="emp_profile_avatar_{{$ObjectSuffix}}" style="background-color:#eeeeeea8;"> <!--  background-image:url({{ asset('media/users/blank.png') }}) -->
														@if($PHOTO_PATH_base64 == "")
															<div class="image-input-wrapper" style="background-image:url({{ asset('media/users/blank.png') }})"></div>
														@else
															<div class="image-input-wrapper" style="background-image:url(  {{$PHOTO_PATH_base64}} )"></div>
														@endif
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
													</div>
													<span class="form-text text-muted">Allowed file types: png, jpg, jpeg.</span>
													<span class="form-text text-muted">
														<button type="button" id="button_emp_upload_{{$ObjectSuffix}}" disabled="disabled" class="btn btn-sm btn-outline-primary">
															<i class="fas fa-upload"></i> Change Profile Photo
														</button>
													</span>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">First Name</label>
												<div class="col-9">
													<input class="form-control form-control-lg form-control-solid" readonly="readonly" value="{{$FIRSTNAME}}" placeholder="First Name" type="text" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Last Name</label>
												<div class="col-9">
													<input class="form-control form-control-lg form-control-solid" readonly="readonly" value="{{$LASTNAME}}" placeholder="Last Name" type="text" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Phone Number</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-phone"></i>
															</span>
														</div>
														<input type="text" class="form-control form-control-lg form-control-solid"  id="text_mobile_{{$ObjectSuffix}}" readonly="readonly" value="{{$MOBILENO}}" placeholder="Phone Number" />
													</div>
													<span class="form-text text-muted">We'll never share your contact number with anyone else.</span>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Email Address</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-at"></i>
															</span>
														</div>
														<input type="text" class="form-control form-control-lg form-control-solid" readonly="readonly" value="{{$email}}" placeholder="Email Address" />
													</div>
													<span class="form-text text-muted">Email will not be publicly displayed.</span>
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab-->
								<!--begin::Tab-->
								<div class="tab-pane px-7" id="tab_account_{{$ObjectSuffix}}" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-2"></div>
										<div class="col-xl-7">
											<div class="my-2">
												<!--begin::Row-->
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left"></label>
													<div class="col-9">
														<h6 class="text-dark font-weight-bold mb-10">Account:</h6>
													</div>
												</div>
												<!--end::Row-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Username</label>
													<div class="col-9">
														<div class="input-group input-group-lg input-group-solid">
															<div class="input-group-prepend">
																<span class="input-group-text">
																	<i class="flaticon-user"></i>
																</span>
															</div>
															<input class="form-control form-control-lg form-control-solid"  value="{{$username}}" type="username" readonly="readonly" placeholder="Username" />
														</div>
													</div>
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Designated Branch</label>
													<div class="col-9">
														<div class="input-group input-group-lg input-group-solid">
															<div class="input-group-prepend">
																<span class="input-group-text">
																	<i class="la la-at"></i>
																</span>
															</div>
															<input type="text" class="form-control form-control-lg form-control-solid"  value="{{$designated_branch}}" readonly="readonly" placeholder="Designated Branch" />
														</div>
														
													</div>
												</div>
												<!--end::Group-->
											</div>
										</div>
									</div>
									<!--end::Row-->
									<div class="separator separator-dashed my-10"></div>
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-2"></div>
										<div class="col-xl-7">
											<!--begin::Row-->
											<div class="row">
												<label class="col-form-label col-3 text-lg-right text-left"></label>
												<div class="col-9">
													<h6 class="text-dark font-weight-bold mb-10">Change Password:</h6>
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Current Password</label>
												<div class="col-9">
													<input type="password" class="form-control" placeholder="Current password" id="text_cur_password_{{$ObjectSuffix}}" name="text_cur_password_{{$ObjectSuffix}}"  />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">New Password</label>
												<div class="col-9">
													<input type="password" class="form-control" placeholder="New Password" id="text_new_password_{{$ObjectSuffix}}" name="text_new_password_{{$ObjectSuffix}}" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Verify Password</label>
												<div class="col-9">
													<input type="password" class="form-control" placeholder="Verify password" id="text_vrfy_password_{{$ObjectSuffix}}" name="text_vrfy_password_{{$ObjectSuffix}}" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">&nbsp;</label>
												<div class="col-9">
													<button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
														<i class="la la-save icon-lg"></i> Change Password
													</button>
												</div>
											</div>
											<!--end::Group-->
										</div>
										<div class="col-xl-2"></div>
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab-->
							</div>
						</div>
					</div>
				</div>
			</div>
			<input type="hidden" id="hidden_empid_{{$ObjectSuffix}}" value="{{$EMPID}}" /> 
		</form>
	</div>
</div>
 <style>
	.image-input .image-input-wrapper{
		width: 200px !important;
		height: 200px !important;
	}
</style>
{{-- 
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
--}}
<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>

<script>
	"use strict";
	var my_profile = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		let xhr;
		let ObjectSuffix;
		let CSRF_token;
		let request_lookup;
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		
		let _initFormValidationThenSubmit = function(){
			const submitButton = document.getElementById('button_save_{{$ObjectSuffix}}');
			const entryForm = document.getElementById('form_my_profile_{{$ObjectSuffix}}');
			const fv = FormValidation.formValidation(entryForm,{
				fields:{
					text_cur_password_{{$ObjectSuffix}}:{
						validators:{
							notEmpty:{
								message: 'The Current Password is required.'
							}
						}
					},
					text_new_password_{{$ObjectSuffix}}:{
						validators:{
							notEmpty:{
								message: 'The New Password is required.'
							}
							,regexp: {
								regexp: /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[$@#_-]).{6,20}$/ 
								,message: 'The new password criteria [ 6 to 20 characters which contain at least one numeric digit, one uppercase and one lowercase letter].'
							}
						}
					},
					text_vrfy_password_{{$ObjectSuffix}}:{
						validators:{
							identical:{
								compare:function(){
									return entryForm.querySelector('[name="text_new_password_{{$ObjectSuffix}}"]').value;
								},
								message: 'The password and its confirm are not the same'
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
			
			/**************************************************************/
			/** Submit Button Handler			                         ****/
			/**************************************************************/
			jQuery("#button_save_{{$ObjectSuffix}}").click(function(e){
				try{
					MainApp.hide_toastr_error();
					fv.validate().then(function(status){
						if(status === 'Valid'){
							submit_form();
						}else{
							MainApp.alertErrorBasic("You have some form errors, please check!");
							MainApp.show_toastr_error("Error","You have some form errors, please check!");
						}
					}); // (End Of) =>  fv.validate().then(function(status)
				}catch(e){
					MainApp.show_toastr_error("Error",e);
				}
			}); // (End Of) => jQuery("#button_save_{{$ObjectSuffix}}").click(function(e)
			
			function submit_form(){
				if(request_lookup == 1){
					MainApp.alertErrorBasic("Your request is being process, please wait!");
					MainApp.show_toastr_error("Error","Your request is being process, please wait!");
					return;
				}
				request_lookup = 1;
				if(xhr && xhr.readystate != 4){xhr.abort();}
				var ajax_url = "{{url('/')}}/administration/user/update_password";
				MainApp.blockUI();
				
				xhr = $.ajax({
					type: "post",
					url: ajax_url, 
					data:{
						_token: "{{ csrf_token() }}"
						,cur_password:jQuery('#text_cur_password_{{$ObjectSuffix}}').val()
						,new_password: jQuery('#text_new_password_{{$ObjectSuffix}}').val()
					},success:function(response){
						MainApp.unblockUI();
						request_lookup = 0;
						if(response.Level == "Granted"){
							jQuery('#button_save_{{$ObjectSuffix}}').remove();
							MainApp.alertInfoBasic(response.Message);
						}else{
							MainApp.alertErrorBasic(response.Message);
							MainApp.show_toastr_error("Error",response.Message);
						}
					},error: function(xhr, exception,errorThrown){
						let msg = '';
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
						MainApp.show_toastr_error("Error",msg);
					}
				});
			} // (End Of) => function submit_form()
			
			/**************************************************************/
			/** (End OF) =>  Submit Button Handler			         ****/
			/**************************************************************/
		} // (End Of) => var _initFormValidationThenSubmit = function()
		
		// Class definition
		let _empPhoto = function(){
			// Elements
			let avatar;
			let offcanvas;
			
			// Private functions
			let _initAside = function(){
				// Mobile offcanvas for mobile mode
				offcanvas = new KTOffcanvas('kt_profile_aside',{
					overlay: true,
					baseClass: 'offcanvas-mobile',
					//closeBy: 'kt_user_profile_aside_close',
					toggleBy:'kt_subheader_mobile_toggle'
				});
			}

			let _initForm = function() {
				avatar = new KTImageInput('emp_profile_avatar_{{$ObjectSuffix}}');
			}

			return{
				// public functions
				init:function(){
					_initAside();
					_initForm();
				}
			};
		}(); // (End Of) => let _empPhoto = function()
		
		let _empPhotoUpload = function(){
			// https://makitweb.com/how-to-upload-image-file-using-ajax-and-jquery/
			return{
				init:function(){

					jQuery("#button_emp_upload_{{$ObjectSuffix}}").click(function(e){
						try{
					        let files = jQuery('#profile_avatar_{{$ObjectSuffix}}')[0].files[0];
							
							var formData = new FormData();
							formData.append('operations', '{ "query": "mutation HO_Archive_Document_Upload_SingleFile($file: Upload!) {HO_Archive_Document_Upload_SingleFile(file: $file, ho_document_id: 13, title:\\"Test Lang\\" ){Level,Message,Status,Public_Path,ID}}", "variables": { "file": null } }');
							formData.append('map', '{ "0": ["variables.file"] }');
							
							formData.append('0', files);
							axios({
								url: "https://lsac.lyr.com.ph/portal-gql-api/public/LYRApiGQL@2022",
								method: "post",
								dataType: 'json',
								data: formData,
								headers: {
									Authorization: 'Bearer  37|ouTPvfqdmbWnDaT2YfzjYPiGIMIRJy3r6Ggbp5Gh'
								}

							})
							.then(response => console.log(response))
							.catch(error => console.log(error));


						 


						}catch(e){
							MainApp.show_toastr_error("Error",e);
						}
					}); // (End Of) => jQuery("#button_emp_upload_{{$ObjectSuffix}}").click(function(e)


					jQuery("#button_emp_upload_1_{{$ObjectSuffix}}").click(function(e){
						try{
							let form_data = new FormData();
					        let files = jQuery('#profile_avatar_{{$ObjectSuffix}}')[0].files[0];
					        form_data.append('emp_photo',files);
							form_data.append('_token', "{{ csrf_token() }}");
							form_data.append('empid', jQuery('#hidden_empid_{{$ObjectSuffix}}').val());
							
							MainApp.hide_toastr_error();
							MainApp.blockUI();
					        jQuery.ajax({
					            url:'{{url('/')}}/administration/employee/upload/photo',
					            type: 'post',
					            data: form_data,
					            contentType:false,
					            processData:false,
					            success:function(response){
									MainApp.unblockUI();
					                if(response.Level == "Granted"){
										MainApp.alertInfoBasic(response.Message);
										
										
										_getUserProfileImageBase64();
					                }else{
										MainApp.show_toastr_error("Error",response.Message);
										MainApp.alertErrorBasic(response.Message);
					                }
					            }
								,error: function(xhr, exception,errorThrown){
									let msg = '';
									$('#div_PDFObject_loading').hide();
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
									MainApp.unblockUI();
									MainApp.alertErrorBasic(msg);
								}
					        }); // (End Of) =>  jQuery.ajax({
						}catch(e){
							MainApp.show_toastr_error("Error",e);
						}
					}); // (End Of) => jQuery("#button_emp_upload_{{$ObjectSuffix}}").click(function(e)

					jQuery('#profile_avatar_{{$ObjectSuffix}}').change(function(){
						if(jQuery(this).val()){
							jQuery('#button_emp_upload_{{$ObjectSuffix}}').removeAttr('disabled'); 
						}else{
							jQuery('#button_emp_upload_{{$ObjectSuffix}}').attr('disabled','disabled');
						}
					});
				} // (End Of) => init:function()
			}; // (End Of) => return{
		}(); // (End Of) => let _empPhotoUpload = function()
		
		let _getUserProfileImageBase64 = function(){
			try{
				MainApp.hide_toastr_error();
				MainApp.blockUI();
				jQuery.ajax({
					url:'{{url('/')}}/administration/user/get_profile_image/base64'
					,type: 'post'
					,data:{
						_token: "{{ csrf_token() }}"
					}
					,success:function(response){
						MainApp.unblockUI();
						
						if(response.Level == "Granted"){
							$('#div_quick_user_photo_path').css("background-image", "url(" + response.PHOTO_PATH_base64 + ")"); 
							$('#img_thumbnail_user_profile_image').attr("src", response.photo_path);
							$('#button_emp_upload_{{$ObjectSuffix}}').remove();
						}
					}
					,error: function(xhr, exception,errorThrown){
						let msg = '';
						$('#div_PDFObject_loading').hide();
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
						MainApp.unblockUI();
						MainApp.alertErrorBasic(msg);
					}
				}); // (End Of) =>  jQuery.ajax({
			}catch(e){
				MainApp.show_toastr_error("Error",e);
			}
		} // (End Of) => let _getUserProfileImageBase64 = function()
		
		return{
			init:function(pObjectSuffix,pCSRF_token){
				ObjectSuffix = pObjectSuffix;
				CSRF_token = pCSRF_token;
				
				jQuery('#text_mobile_{{$ObjectSuffix}}').inputmask("mask", { "mask": "+63999 999 9999" });
				
				_empPhoto.init();
				_empPhotoUpload.init();
				
				_initFormValidationThenSubmit();
			} // (End Of) => init:function(pObjectSuffix,pCSRF_token)
				
		}; // End of return
	}(); // End of var my_profile = function()
	
	my_profile.init("{{$ObjectSuffix}}","{{ csrf_token() }}");	
	try{
		document.title = "{{ config('app.project_name') }} | My Profile";
		jQuery("#hidden_page_load").val("employee_entry");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>
	