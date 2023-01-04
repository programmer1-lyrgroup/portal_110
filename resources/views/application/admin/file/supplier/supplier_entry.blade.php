<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5"><i class="fas fa-warehouse icon-lg"></i> <mark>{{$form_title}}</mark></label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" class="btn btn-sm btn-danger mr-2"
				onclick="javascript:MainApp.setPage(this);"
				attr-href="{{url('/')}}/{{$Mod_App}}/Administration/File/Supplier">  
				<i class="flaticon2-back-1 icon-lg"></i> Back 
			</button>
			@if($write_access =='1')
			<button type="button" class="btn btn-sm btn-success mr-2" id="button_save_{{$ObjectSuffix}}">
				<i class="la la-save icon-lg"></i> Save
			</button>
			@endif
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
		<form class="form" id="form_entry_{{$ObjectSuffix}}">
			<div class="form-group row mb-4">
				<div class="col-lg-12 col-md-12">
					<span style="color:red;">All fields with (*) are required.</span>
					<hr class="mt-0 mb-2" />
					<div class="accordion accordion-solid accordion-svg-toggle" id="accordionBasicInformation_{{$ObjectSuffix}}">
						<div class="card">
							<div class="card-header">
								<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseBasicInformation_{{$ObjectSuffix}}">
									<div class="card-label"><i class="flaticon-information icon-md"></i> Basic Information</div>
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
							<div class="collapse show" id="collapseBasicInformation_{{$ObjectSuffix}}" data-parent="#accordionBasicInformation_{{$ObjectSuffix}}">
								<div class="card-body">
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_supplier_{{$ObjectSuffix}}">Supplier Name <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Supplier Name" @if($write_access =='0') disabled="disabled" @endif maxlength="200" id="text_supplier_{{$ObjectSuffix}}" name="text_supplier_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_address_{{$ObjectSuffix}}">Address <span style="color:red;"> *</span></label>
													<textarea class="form-control" @if($write_access =='0') disabled="disabled" @endif maxlength="1000"  style="resize:none;" rows="6" id="text_address_{{$ObjectSuffix}}" name="text_address_{{$ObjectSuffix}}"></textarea>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-12">
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_tin_{{$ObjectSuffix}}">T.I.N.</label>
													<input type="text" class="form-control" placeholder="T.I.N." @if($write_access =='0') disabled="disabled" @endif maxlength="20" id="text_tin_{{$ObjectSuffix}}" name="text_tin_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_telno_{{$ObjectSuffix}}">Telephone Number</label>
													<input type="text" class="form-control" placeholder="Telephone Number" @if($write_access =='0') disabled="disabled" @endif maxlength="14" id="text_telno_{{$ObjectSuffix}}" name="text_telno_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group mb-1">
												<label class="col-form-label" for="text_lead_time_{{$ObjectSuffix}}">Lead Time</label>
												<div class="input-group">
													<input type="text" class="form-control" placeholder="Lead Time" @if($write_access =='0') disabled="disabled" @endif maxlength="10" id="text_lead_time_{{$ObjectSuffix}}" name="text_lead_time_{{$ObjectSuffix}}" />
													<div class="input-group-append">
														<span class="input-group-text">Day/s</span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="accordion accordion-solid accordion-svg-toggle mt-4" id="accordionContactPerson_{{$ObjectSuffix}}">
						<div class="card">
							<div class="card-header">
								<div class="card-title card-custom-tittle-01" data-toggle="collapse" data-target="#collapseContactPerson_{{$ObjectSuffix}}">
									<div class="card-label"><i class="fas fa-person-booth icon-md"></i> Contact Person</div>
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
							<div class="collapse show" id="collapseContactPerson_{{$ObjectSuffix}}" data-parent="#accordionContactPerson_{{$ObjectSuffix}}">
								<div class="card-body">
									<div class="form-group row">
										<div class="col-lg-6 col-md-12">
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_contact_person_{{$ObjectSuffix}}">Name <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Contact Person" @if($write_access =='0') disabled="disabled" @endif maxlength="200" id="text_contact_person_{{$ObjectSuffix}}" name="text_contact_person_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_position_{{$ObjectSuffix}}">Position <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Position" @if($write_access =='0') disabled="disabled" @endif maxlength="200" id="text_position_{{$ObjectSuffix}}" name="text_position_{{$ObjectSuffix}}" />
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-12">
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_mobile_{{$ObjectSuffix}}">Mobile Number <span style="color:red;"> *</span></label>
													<input type="text" class="form-control" placeholder="Mobile Number" @if($write_access =='0') disabled="disabled" @endif maxlength="14" id="text_mobile_{{$ObjectSuffix}}" name="text_mobile_{{$ObjectSuffix}}" />
												</div>
											</div>
											<div class="form-group row mb-1">
												<div class="col-lg-12 col-md-12">
													<label class="col-form-label" for="text_email_{{$ObjectSuffix}}">Email Address</label>
													<input type="email" class="form-control" placeholder="Email Address" @if($write_access =='0') disabled="disabled" @endif maxlength="100" id="text_email_{{$ObjectSuffix}}" name="text_email_{{$ObjectSuffix}}" />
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
			<input type="hidden" id="hidden_supplier_id_{{$ObjectSuffix}}" value="" /> 
		</form>
	</div>
</div>
<script>
	"use strict";
	var sup_entry = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		let xhr;
		let request_lookup = 0;
		let ObjectSuffix;
		let CSRF_token;
		let $toastlast;
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		
		let _maxLength=function(){
			jQuery('#text_supplier_{{$ObjectSuffix}}, #text_contact_person_{{$ObjectSuffix}}, #text_position_{{$ObjectSuffix}}').maxlength({
			   threshold:2,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_tin_{{$ObjectSuffix}}').maxlength({
			   threshold:12,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_telno_{{$ObjectSuffix}}').maxlength({
			   threshold:8,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_mobile_{{$ObjectSuffix}}').maxlength({
			   threshold:11,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_email_{{$ObjectSuffix}}').maxlength({
			   threshold:5,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_lead_time_{{$ObjectSuffix}}').maxlength({
			   threshold:1,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
			
			jQuery('#text_address_{{$ObjectSuffix}}').maxlength({
			   threshold:10,
			   placement: 'bottom-left',
			   warningClass: "label label-warning label-rounded label-inline",
			   limitReachedClass: "label label-success label-rounded label-inline"
			});
		}; // (End Of) => let _maxLength=function()
		
		let _initFormValidationThenSubmit = function(){
			const submitButton = document.getElementById('button_save_{{$ObjectSuffix}}');
			const entryForm = document.getElementById('form_entry_{{$ObjectSuffix}}');
			const fv = FormValidation.formValidation(entryForm,{
				fields:{
					text_supplier_{{$ObjectSuffix}}:{
						validators: {
							notEmpty: {
								message: 'The supplier name is required.'
							},
							stringLength:{
								min: 2,
								max: 250,
								message: 'The supplier name must be more than 2 and less than 250 characters long.'
							},
							regexp: {
								regexp: /^[a-zA-Z0-9_ ]+$/,
								message: 'The supplier name can only consist of alphabets, numbers, underscore and spaces.'
							}
						}
					},
					text_mobile_{{$ObjectSuffix}}:{
						validators: {
							notEmpty: {
								message: 'The mobile number is required.'
							},
							stringLength:{
								min: 2,
								max: 15,
								message: 'The mobile number must be more than 2 and less than 15 characters long.'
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
					text_address_{{$ObjectSuffix}}:{
						validators: {
							notEmpty: {
								message: 'The customer address is required.'
							},
							stringLength:{
								min: 6,
								max: 1000,
								message: 'The customer address must be more than 6 and less than 1000 characters long.'
							},
							regexp: {
								regexp: /^[a-zA-Z0-9_,.#\n ]+$/,
								message: 'The customer address can only consist of alphabets, numbers, underscore, comma, period, number sign and spaces.'
							}
						}
					},
					
					text_contact_person_{{$ObjectSuffix}}:{
						validators: {
							notEmpty: {
								message: 'The contact person name is required.'
							},
							stringLength:{
								min: 2,
								max: 200,
								message: 'The contact person must be more than 2 and less than 200 characters long.'
							},
							regexp: {
								regexp: /^[a-zA-Z0-9_ ]+$/,
								message: 'The contact person can only consist of alphabets, numbers, underscore and spaces.'
							}
						}
					},
				  
					text_position_{{$ObjectSuffix}}:{
						validators: {
							notEmpty: {
								message: 'The contact person position name is required.'
							},
							stringLength:{
								min: 2,
								max: 200,
								message: 'The contact person position name must be more than 2 and less than 200 characters long.'
							},
							regexp: {
								regexp: /^[a-zA-Z0-9_ ]+$/,
								message: 'The contact person position name can only consist of alphabets, numbers, underscore and spaces.'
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
			
			jQuery('#text_mobile_{{$ObjectSuffix}}').inputmask("mask", { "mask": "+63999 999 9999" });
			jQuery('#text_telno_{{$ObjectSuffix}}').inputmask("mask", { "mask": "(999) 999-9999" });
			
			/**************************************************************/
			/** Submit Button Handler			                                          ****/
			/**************************************************************/
			jQuery("#button_save_{{$ObjectSuffix}}").click(function(e){
				try{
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
				let ajax_url="";
				if("{{$FORM_MODE}}"=="NEW"){
					ajax_url = "{{url('/')}}/{{$Mod_App}}/Administration/File/Supplier/new";
				}else{
					ajax_url = "{{url('/')}}/{{$Mod_App}}/Administration/File/Supplier/update";
				}
				MainApp.blockUI();
				xhr = $.ajax({
					type: "post",
					url: ajax_url, 
					data:{
						_token: "{{ csrf_token() }}"
						,FORM_MODE: "{{$FORM_MODE}}"
						,supplier_id: jQuery('#hidden_supplier_id_{{$ObjectSuffix}}').val()
						 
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
			/** (End Of) Submit Button Handler			                                ****/
			/**************************************************************/
		}; // (End Of) => let _initFormValidationThenSubmit = function()
		
		return{
			init:function(pObjectSuffix,pCSRF_token){
				ObjectSuffix = pObjectSuffix;
				CSRF_token = pCSRF_token;
				
				_maxLength();
				_initFormValidationThenSubmit();
			} // (End Of) => init:function(pObjectSuffix,pCSRF_token)
			
			
		}; // End of return
	}(); // End of var sup_entry = function()
	
	sup_entry.init("{{$ObjectSuffix}}","{{ csrf_token() }}");	
	try{
		document.title = "{{ config('app.project_name') }} | {{$form_title}}";
		jQuery("#hidden_page_load").val("supplier_entry");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>