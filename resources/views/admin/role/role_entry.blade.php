<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }}
	{{ Metronic::printClasses('html') }}>

<head>
	<meta charset="utf-8" />

	{{-- Title Section --}}
	<title>{{ config('app.project_name') }} | @yield('title', $page_title ?? '')</title>

	{{-- Meta Data --}}
	<meta name="description" content="@yield('page_description', $page_description ?? '')" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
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
				<form class="form" id="form_role_entry_{{$ObjectSuffix}}">
					<div class="d-flex flex-column-fluid">
						<div class="container mt-2">
							<div class="accordion accordion-solid">
								<div class="card">
									<div class="card-header">
										<div class="card-title" style="background-color:#ffffff;">
											<div
												class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap p-0">
												<div class="d-flex align-items-center">
													<div class="card-label"><label
															class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>{{$form_title}}</mark></label>
													</div>
												</div>
												<!-- end::Info-->
												<!-- begin::Toolbar-->
												<div class="d-flex align-items-center flex-wrap mr-2">
													<button type="button" class="btn btn-sm btn-danger mr-2"
														id="button_close_{{$ObjectSuffix}}"><i
															class="fas fa-window-close icon-lg"></i> Close</button>
													<button type="button" class="btn btn-sm btn-success mr-2"
														id="button_save_{{$ObjectSuffix}}">
														<i class="la la-save icon-lg"></i> Save
													</button>
												</div>
												<!-- end::Toolbar-->
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="accordion accordion-solid accordion-svg-toggle"
								id="accordionRoleInformation_{{$ObjectSuffix}}">
								<div class="card">
									<div class="card-header">
										<div class="card-title pt-3 pb-3" data-toggle="collapse"
											data-target="#collapseRoleInformation_{{$ObjectSuffix}}">
											<div class="card-label"><i class="fas fa-info-circle icon-md"></i> Role
												Information</div>
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
												<svg xmlns="http://www.w3.org/2000/svg"
													xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
													height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24" />
														<path
															d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z"
															fill="#000000" fill-rule="nonzero" />
														<path
															d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z"
															fill="#000000" fill-rule="nonzero" opacity="0.3"
															transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</div>
									</div>
									<div id="collapseRoleInformation_{{$ObjectSuffix}}" class="collapse show"
										data-parent="#accordionRoleInformation_{{$ObjectSuffix}}">
										<div class="card-body">
											<div class="form-group row mb-1">
												<div class="col-lg-4">
													<label for="text_role_code_{{$ObjectSuffix}}">Role Code</label>
													<input type="text" class="form-control" placeholder="Role Code"
														value="{{$GROLECODE}}" name="text_role_code_{{$ObjectSuffix}}"
														id="text_role_code_{{$ObjectSuffix}}" maxlength="40" />
												</div>
												<div class="col-lg-4">
													<label for="text_role_name_{{$ObjectSuffix}}">Role Name</label>
													<input type="text" class="form-control" placeholder="Role Name"
														value="{{$ROLENAME}}" name="text_role_name_{{$ObjectSuffix}}"
														id="text_role_name_{{$ObjectSuffix}}" maxlength="150" />
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="accordion accordion-solid accordion-svg-toggle"
								id="accordionRoleDetails_{{$ObjectSuffix}}">
								<div class="card">
									<div class="card-header">
										<div class="card-title pt-3 pb-3" data-toggle="collapse"
											data-target="#collapseRoleDetails_{{$ObjectSuffix}}">
											<div class="card-label"><i class="fas fa-th-list icon-md"></i> Role Details
											</div>
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
												<svg xmlns="http://www.w3.org/2000/svg"
													xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
													height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24" />
														<path
															d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z"
															fill="#000000" fill-rule="nonzero" />
														<path
															d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z"
															fill="#000000" fill-rule="nonzero" opacity="0.3"
															transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</div>
									</div>
									<div id="collapseRoleDetails_{{$ObjectSuffix}}" class="collapse show"
										data-parent="#accordionRoleDetails_{{$ObjectSuffix}}">
										<div class="card-body">
											<div class="form-group row">
												<div class="col-lg-6 col-md-12 col-sm-12">
													<div id="div_RoleDetTree_{{$ObjectSuffix}}" class="tree-demo"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div> <!-- end < div class="container"> -->
					</div>
					<!--end:: < div class="d-flex flex-column-fluid"> -->
				</form>
			</div>
			<!--End::Content-->
		</div>
	</div>
</body>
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

{{-- Global Theme JS Main App  --}}
@foreach(config('layout.resources.js_end_portion') as $script)
	<script src="{{ asset($script) }}" type="text/javascript"></script>
@endforeach
<script>
	"use strict";
		
		var updated_role_code = "";
		var index_role_entry = function(){
			// ----------------------------------------------------------------------------------------------
			// -- Namespace Global Variable
			// ----------------------------------------------------------------------------------------------
			var request_lookup = 0;
			var ObjectSuffix;
			var CSRF_token;
			var table_name;
			var $toastlast;
			// ----------------------------------------------------------------------------------------------
			// -- (End of) Namespace Global Variable
			// ----------------------------------------------------------------------------------------------
			
			var _initFormValidationThenSubmit = function(){
			    const submitButton = document.getElementById('button_save_{{$ObjectSuffix}}');
			    const entryForm = document.getElementById('form_role_entry_{{$ObjectSuffix}}');
			    const fv = FormValidation.formValidation(entryForm,{
			        fields: {
			            text_role_code_{{$ObjectSuffix}}:{
			                validators:{
			                    notEmpty:{
			                        message: 'The role code is required'
			                    },
			                    stringLength:{
			                        min: 3,
			                        max: 40,
			                        message: 'The role code must be more than 3 and less than 40 characters long'
			                    },
			                    regexp: {
			                        regexp: /^[a-zA-Z0-9_]+$/,
			                        message: 'The role code can only consist of alphabetical, number and underscore'
			                    }
			                }
			            },
			            text_role_name_{{$ObjectSuffix}}:{
			                validators: {
			                    notEmpty: {
			                        message: 'The role name is required'
			                    },
			                    stringLength:{
			                        min: 3,
									max: 150,
			                        message: 'The role name must be more than 3 and less than 150 characters long'
			                    },
			                    regexp: {
			                        regexp: /^[a-zA-Z0-9_ ]+$/,
			                        message: 'The role name can only consist of alphabetical, number, underscore and spaces'
			                    }
			                }
			            },
			        },
			        plugins:{
						trigger: new FormValidation.plugins.Trigger(),
						// Bootstrap Framework Integration
						bootstrap: new FormValidation.plugins.Bootstrap(),
			        },
			    }).on('core.form.validating', function(){
			        //Do nothing for now
			    });
				
				jQuery("#button_save_{{$ObjectSuffix}}").click(function(e){
					try{
				        fv.validate().then(function(status){
							if(status === 'Valid'){
								var UserAccess = getRoleDetails();
								if(UserAccess.length<=0){
									index_role_entry.init_show_toastr_error("Error","New Role Settings details is empty, please check!");
								}else{
									submit_form(UserAccess);
								}
							}else{
								MainApp.alertErrorBasic("You have some form errors, please check!");
								index_role_entry.init_show_toastr_error("Error","You have some form errors, please check!");
							}
				        }); // (End Of) =>  fv.validate().then(function(status)
					}catch(e){
						index_role_entry.init_show_toastr_error("Error",e);
					}
				}); // (End Of) => jQuery("#button_save_{{$ObjectSuffix}}").click(function(e)
				
				function getRoleDetails(){
					var items = jQuery("#div_RoleDetTree_{{$ObjectSuffix}}").jstree("get_selected",true);
					var RoleDetails =	[];
					$.each(eval(items), function (obj, val){
						RoleDetails.push({"GAPPCODE": val.id});
					}); // close for $.each(eval(items), function (obj, val){
					return RoleDetails;
				} // (End Of) => function getRoleDetails()
				
				function submit_form(pUserAccess){
					if(request_lookup == 1){
						MainApp.alertErrorBasic("Your request is being process, please wait!");
						return;
					}
					request_lookup = 1;
					
					// Display LoadingOverlay
					jQuery("#div_root").LoadingOverlay("show"); 
					
					if(global_xhr && global_xhr.readystate != 4){global_xhr.abort();}
					var ajax_url="";
					if("{{$FORM_MODE}}"=="NEW"){
						ajax_url = "{{url('/')}}/administration/role/new";
					}else{
						ajax_url = "{{url('/')}}/administration/role/update";
					}
					global_xhr = $.ajax({
						type: "post",
						url: ajax_url, 
						data: {
							_token: "{{ csrf_token() }}"
							,selrolecode: "{{ isset($GROLECODE)?$GROLECODE:'' }}"
							,role_code: jQuery('#text_role_code_{{$ObjectSuffix}}').val()
							,role_name: jQuery('#text_role_name_{{$ObjectSuffix}}').val()
							,form_mode: "{{$FORM_MODE}}"
							,role_details: JSON.stringify(pUserAccess)
						},success:function(response){
							request_lookup = 0;
							jQuery("#div_root").LoadingOverlay("hide", true);
							
							if(response.Level=="Error"){
								setTimeout(
									MainApp.alertErrorBasic(response.Message)
								,1000); 
							}else{
								updated_role_code = jQuery('#text_role_code_{{$ObjectSuffix}}').val();
								setTimeout(function(){
										MainApp.alertInfoBasic(response.Message);
										jQuery("#button_save_{{$ObjectSuffix}}").remove();
									}
								,1000); 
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
							jQuery("#div_root").LoadingOverlay("hide", true);
							MainApp.alertErrorBasic(msg);
						}
					});
				} // (End Of) => function submit_form()
				
			} // (End Of) => var _initFormValidationThenSubmit = function()
			
			return{
				init:function(pObjectSuffix,pCSRF_token){
					ObjectSuffix = pObjectSuffix;
					CSRF_token = pCSRF_token;
					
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
					
					jQuery("#button_close_{{$ObjectSuffix}}").click(function(e){
						e.preventDefault();
						self.close();
					});
					
					index_role_entry.init_treeview();
					_initFormValidationThenSubmit();
				} // End of init:function(pObjectSuffix,pCSRF_token)
				
				,init_show_toastr_error:function(pTitle, pMessage){
					try{toastr.clear($toastlast);}catch(e){console.log(e);}
					try{toastr.clear();}catch(e){console.log(e);}
					
					setTimeout(
						function(){
							$toastlast = toastr["error"](pMessage, pTitle); // Wire up an event handler to a button in the toast, if it exists
						}
					,200);
					
				} // (End Of) => init_show_toastr_error:function(pTitle, pMessage)
				
				,init_loading_overlay_sample:function(){
					jQuery("#div_root").LoadingOverlay("show");

					// Here we might call the "hide" action 2 times, or simply set the "force" parameter to true:
					jQuery("#div_root").LoadingOverlay("hide", true);
					
				} // (End Of) => init_loading_overlay_sample:function()
				
				,init_treeview:function(){
					var rsRole = <?php echo json_encode($rsRole); ?>; // GROUPNO, PARENTCODE, GAPPCODE, APPNAME, URL, HASCHILD, CLASS_ICON, selected
					var jTreeData=[];
					jQuery.each(eval(rsRole), function (obj, val){
						jTreeData.push(
							{
								"id": val.id
								,"parent":val.parent
								,"text":val.text
								,"icon":val.icon
								,'state':{'opened':true, "selected":(val.selected==1?true:false) }
							}
						);
					}); // (End Of) => $.each(eval(rsRole), function (obj, val)
					
					jQuery('#div_RoleDetTree_{{$ObjectSuffix}}').jstree({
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
				} // (End Of) => init_treeview:function()
				
				,init_treeview_sample_static_data:function(){ // init_treeview_sample_static_data
					jQuery('#div_RoleDetTree_{{$ObjectSuffix}}').jstree({
						 "plugins": ["wholerow", "checkbox", "types"],
						 "core": {
						     "themes": {
						         "responsive": false
						     },
						     "data": [{
						            "text": "Same but with checkboxes",
						             "children": [{
						                 "text": "initially selected",
						                 "state": {
						                     "selected": true
						                 }
						             }, {
						                 "text": "custom icon",
						                 "icon": "fa fa-warning text-danger"
						             }, {
						                 "text": "initially open",
						                 "icon": "fa fa-folder text-default",
						                 "state": {
						                     "opened": true
						                 },
						                 "children": ["Another node"]
						             }, {
						                 "text": "custom icon",
						                 "icon": "fa fa-warning text-waring"
						             }, {
						                 "text": "disabled node",
						                 "icon": "fa fa-check text-success",
						                 "state": {
						                     "disabled": true
						                 }
						             }]
						         },
						         "And wholerow selection"
						     ]
						 },
						 "types": {
						     "default": {
						         "icon": "fa fa-folder text-warning"
						     },
						     "file": {
						         "icon": "fa fa-file  text-warning"
						     }
						 },
					}); // (End Of ) = > jQuery('#div_RoleDetTree_{{$ObjectSuffix}}').jstree({
				} // (End Of) => init_treeview_sample_static_data:function()
				
			}; // End of return
		}(); // End of var index_role_entry = function()
</script>
<script>
	//URL: https://developer.mozilla.org/en-US/docs/Web/API/WindowEventHandlers/onbeforeunload
	window.addEventListener('beforeunload', function(e){
		// Cancel the event
		e.preventDefault(); // If you prevent default behavior in Mozilla Firefox prompt will always be shown
		// Chrome requires returnValue to be set
		
		try{
			window.opener.index_role.force_update_display_and_data(updated_role_code);
			
			delete e['returnValue'];
		}catch(e){
			alert(e);
		}
	});
</script>
<script>
	jQuery(document).ready(function(){
		index_role_entry.init("{{$ObjectSuffix}}","{{ csrf_token() }}");	
		try{
			document.title = "{{ config('app.project_name') }} | Role Management Entry Form";
			jQuery("#hidden_page_load").val("role_management_entry");
		}catch(e){MainApp.alertErrorBasic(e);}
	}); // (End Of) => jQuery(document).ready(function()
</script>

</html>