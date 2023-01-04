<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Communication/Group.svg','svg-icon-lg') }}<mark>User</mark> Summary</label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" 
				@if($User_New == 0) 
					class="btn btn-sm btn-secondary  mr-2"
					disabled="disabled" 
				@else
					class="btn btn-sm btn-success mr-2"
					onclick="index_user.open_new_window_for_user_entry('new','');" 
				@endif 
				>
				<i class="la la-plus"></i> New
			</button>
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
		<div class="card card-custom card-sticky">
			<div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
				<div class="form-group row col-lg-12 col-md-12 col-sm-12 p-4" style="margin-bottom: 4px;">
					<div class="col-lg-2 col-md-6 col-sm-12">
						<label class="col-form-label" for="text_user_name_{{$ObjectSuffix}}">User Name:</label>
						<input type="text" id="text_user_name_{{$ObjectSuffix}}" value="{{$username}}" placeholder="User Name" maxlength="60" class="form-control" />
					</div>
					<div class="col-lg-3 col-md-6 col-sm-12">
						<label class="col-form-label" for="text_emp_name_{{$ObjectSuffix}}">Employee Name:</label>
						<div class="input-group">
							<input type="text" id="text_emp_name_{{$ObjectSuffix}}" value="{{$emp_name}}"  placeholder="Employee Name" maxlength="100" class="form-control" />
							<div class="input-group-append">
								<button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary" ><i class="fas fa-search icon-lg"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body">
				<!--begin: -->
				<table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_index_{{$ObjectSuffix}}">
					<thead>
						<tr>
							<th>ACTION</th>
							<th>USER NAME</th>
							<th>EMPLOYEE NAME</th>
							<th>BRANCH LOCATION</th>
							<th>LAST LOGIN</th>
							<th>LAST FAILED LOGIN</th>
							<th>USER_ID</th>
							<th>UUID</th>
							<th>TMP_PHOTO_PATH</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
				<!--end: Datatable-->
			</div>
		</div>
	</div> <!-- end <div class="container"> -->
</div> <!--end:: <div class="d-flex flex-column-fluid"> -->

<div class="modal fade" id="div_modal_user_reset_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header violet p-4">
                <h5 class="modal-title" id="h5_modal_title_{{$ObjectSuffix}}">Reset Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
				<div class="form-group row text-center mb-1">
					<div class="col-lg-12 col-md-12">
						<div class="image-input image-input-outline" style="background-color:#eeeeeea8;"> <!--  background-image:url({{ asset('media/users/blank.png') }}) -->
							<div id="div_modal_user_reset_emp_photo_{{$ObjectSuffix}}" class="image-input-wrapper" style="background-image:url({{ asset('media/users/blank.png') }})"></div>
							<div id="div_modal_user_reset_emp_photo_spinner_{{$ObjectSuffix}}" class="spinner spinner-track spinner-danger spinner-right spinner-lg"></div>
						</div>
					</div>
				</div>
				<div class="form-group row mb-1">
					<div class="col-lg-12 col-md-12">
						<label class="col-form-label" for="text_modal_user_reset_username_{{$ObjectSuffix}}">User Name</label>
						<input type="username" class="form-control" placeholder="User Name"  style="background-color:#F3F6F9 !important;" id="text_modal_user_reset_username_{{$ObjectSuffix}}" readonly="readonly" />
					</div>
				</div>
				<div class="form-group row mb-1">
					<div class="col-lg-12 col-md-12">
						<label class="col-form-label" for="text_modal_user_reset_emp_name_{{$ObjectSuffix}}">Employee Name</label>
						<input type="text" class="form-control" placeholder="Employee Name"  style="background-color:#F3F6F9 !important;" id="text_modal_user_reset_emp_name_{{$ObjectSuffix}}" readonly="readonly" />
					</div>
				</div>
				<div class="form-group row mb-1">
					<div class="col-lg-12 col-md-12">
						<label class="col-form-label" for="text_modal_user_reset_new_pass_{{$ObjectSuffix}}">New Password</label>
						<input type="password" class="form-control" placeholder="New Password"  id="text_modal_user_reset_new_pass_{{$ObjectSuffix}}" maxlength="60" />
					</div>
				</div>
			</div>
			<div class="modal-footer  p-3">
				<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
					<div class="d-flex align-items-center">
						<button type="button" class="btn btn-light-primary font-weight-bold" id="button_modal_user_reset_{{$ObjectSuffix}}"><i class="far fa-save"></i>  Reset</button>
					</div>
					<div class="d-flex align-items-center">
						<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close</button>
					</div>
				</div>
			</div>
        </div>
    </div>
</div>
<style>
	.image-input .image-input-wrapper{
		width: 200px !important;
		height: 200px !important;
	}
</style>
<script type="text/javascript">
	"use strict";
	var index_user = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		var xhr;
		var search_lookup = 0;
		var ObjectSuffix;
		var CSRF_token;
		var table_name;
		var dt_user;
		
		var TBLRow_IDX_ACTION = 0, TBLRow_IDX_USER_NAME = 1, TBLRow_IDX_EMPLOYEE_NAME = 2;
		var TBLRow_IDX_BRANCH_LOCATION = 3, TBLRow_IDX_LAST_LOGIN = 4, TBLRow_IDX_LAST_FAILED_LOGIN = 5, TBLRow_IDX_USER_ID = 6, TBLRow_IDX_UUID = 7, TBLRow_IDX_TMP_PHOTO_PATH=8;
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		
		return{
			init:function(pObjectSuffix,pCSRF_token){
				ObjectSuffix = pObjectSuffix;
				CSRF_token = pCSRF_token;
				table_name = '#dt_index_{{$ObjectSuffix}}';		
				
				$("#button_search_{{$ObjectSuffix}}").click(function(e){
					e.preventDefault();
					index_user.init_search();
				});
				
				$("#text_user_name_{{$ObjectSuffix}}").keypress(function(e){
					if(e.keyCode == 13){
						e.preventDefault();
						index_user.init_search();
					}
				});
				
				$("#text_emp_name_{{$ObjectSuffix}}").keypress(function(e){
					if(e.keyCode == 13){
						e.preventDefault();
						index_user.init_search();
					}
				});
				
				index_user.init_data_table();
				index_user.init_data_table_action_buttons();
				index_user.init_modal_user_reset_password();
				index_user.init_search();
			} // End of init:function(pObjectSuffix,pCSRF_token)
			
			,init_data_table_action_buttons:function(){
				jQuery(table_name + " tbody").on('click',"a.btn-Edit", function(e){
					var nRow   = jQuery(this).parents('tr')[0];
					var aData  = dt_user.row( nRow ).data();
					var uuid   = aData["uuid"];
					var user_id = aData["user_id"];
					index_user.open_new_window_for_user_entry("update",user_id);
				}); // (End Of) => jQuery(table_name + " tbody").on('click',"a.btn-Edit", function (e)
				
				jQuery(table_name + " tbody").on('click',"a.btn-Reset", function(e){
					try{
						var nRow = jQuery(this).parents('tr')[0];
						var aData = dt_user.row( nRow ).data();
						var TMP_PHOTO_PATH = aData["tmp_photo_path"];
						
						jQuery("#text_modal_user_reset_username_{{$ObjectSuffix}}").val(aData["username"]);
						jQuery("#text_modal_user_reset_emp_name_{{$ObjectSuffix}}").val(aData["employee_name"]);
						jQuery("#text_modal_user_reset_new_pass_{{$ObjectSuffix}}").val("");
						
						if(TMP_PHOTO_PATH == ""){
							jQuery("#div_modal_user_reset_emp_photo_{{$ObjectSuffix}}").css('background-image', 'url({{ asset("media/users/blank.png") }})');
							jQuery("#div_modal_user_reset_emp_photo_spinner_{{$ObjectSuffix}}").show();
							index_user.init_get_emp_photo(aData["user_id"],aData["avatar"],aData["uuid"]);
						}else{
							var photo_url = "{{url('/')}}/tmp/images/" + TMP_PHOTO_PATH;
							jQuery("#div_modal_user_reset_emp_photo_{{$ObjectSuffix}}").css('background-image', 'url(' + photo_url + ')');
							jQuery("#div_modal_user_reset_emp_photo_spinner_{{$ObjectSuffix}}").hide();
						}
						
						MainApp.hide_toastr_error();
						jQuery("#div_modal_user_reset_{{$ObjectSuffix}}").modal('toggle');
						setTimeout(function(){jQuery("#text_modal_user_reset_new_pass_{{$ObjectSuffix}}").focus();}, 500); 
					}catch(e){
						MainApp.unblockUI();
						MainApp.alertErrorBasic(e);
					}
				}); // (End Of) => jQuery(table_name + " tbody").on('click',"a.btn-Edit", function (e)
			} // (End Of) => init_data_table_action_buttons:function()
			
			,init_modal_user_reset_password:function(){
				jQuery("#div_modal_user_reset_{{$ObjectSuffix}}").modal({
					  backdrop:"static"
					  ,keyboard:true
					  ,focus:true
					  ,show:false
				});
				
				jQuery("#button_modal_user_reset_{{$ObjectSuffix}}").click(function(e){
					var rPassword = jQuery("#text_modal_user_reset_new_pass_{{$ObjectSuffix}}").val().trim();
					jQuery("#text_modal_user_reset_new_pass_{{$ObjectSuffix}}").val(rPassword);
					
					if(rPassword == ""){
						MainApp.alertErrorBasic("New Password is missing!","input_text",jQuery("#text_modal_user_reset_new_pass_{{$ObjectSuffix}}"));
						return false;
					}
					if(xhr && xhr.readystate != 4) {xhr.abort();}
					
					MainApp.blockUI_Object(jQuery('#div_modal_user_reset_{{$ObjectSuffix}}'));
					try{
						xhr = jQuery.ajax({
							type: "post",
							url: "{{url('/')}}/administration/user/reset/password", 
							data:{
							    _token: "{{ csrf_token() }}"
								,new_password: rPassword
								,user_name: jQuery("#text_modal_user_reset_username_{{$ObjectSuffix}}").val()
							},
							success:function(response){
								MainApp.unblockUI_Object(jQuery('#div_modal_user_reset_{{$ObjectSuffix}}'));
								if(response.Level == "Granted"){
									MainApp.alertInfoBasic(response.Message);
									MainApp.show_toastr_info("Reset Password",response.Message);
									jQuery("#div_modal_user_reset_{{$ObjectSuffix}}").modal('hide');
									
								}else{
									MainApp.alertErrorBasic(response.Message);
								}
							},error: function(xhr, exception,errorThrown){
								search_lookup=0;
								MainApp.unblockUI_Object(jQuery('#div_modal_user_reset_{{$ObjectSuffix}}'));
								var msg = '';
								if(xhr.status === 0) {
									msg = 'Not connected.\n Verify your Network.';
								}else if (xhr.status == 404) {
									msg = "Page not found!";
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
								MainApp.alertErrorBasic(msg);
							}
						}); // end of  xhr = $.ajax(
					}catch(e){
						MainApp.unblockUI_Object(jQuery('#div_modal_user_reset_{{$ObjectSuffix}}'));
						MainApp.alertErrorBasic(e);
					}
				}); // (End Of) => jQuery("#button_modal_user_reset_{{$ObjectSuffix}}").click(function(e)
			} // (End Of) => init_modal_users_reset:function()
			
			,init_get_emp_photo:function(userid,filename,dt_uuid){
				try{
					jQuery.ajax({
						type: "post",
						url: "{{url('/')}}/administration/employee/get/photo", 
						data: {
						    _token: "{{ csrf_token() }}"
							,userid: userid
							,filename: filename
							,dt_uuid: dt_uuid
						},
						success:function(response){
							if(response.Level == "Granted"){
								var photo_url = "{{url('/')}}/tmp/images/" + response.image_path;
								jQuery("#div_modal_user_reset_emp_photo_{{$ObjectSuffix}}").css('background-image', 'url(' + photo_url + ')');
								jQuery("#div_modal_user_reset_emp_photo_spinner_{{$ObjectSuffix}}").hide();
								
								// Find indexes of rows which have `Yes` in the second column
								var indexes = dt_user.rows().eq( 0 ).filter( function (rowIdx){
								    return dt_user.cell( rowIdx, TBLRow_IDX_UUID ).data() === response.dt_uuid ? true : false;
								} );
							   
								dt_user.cell( indexes, TBLRow_IDX_TMP_PHOTO_PATH ) // note that you could actually pass in 'this' as the row selector!
						        .data( response.image_path )
						        .draw();
								
							}else{
								MainApp.alertErrorBasic(response.Message);
							}
						},error: function(xhr, exception,errorThrown){
							search_lookup=0;
							MainApp.unblockUI();
							var msg = '';
							if(xhr.status === 0) {
								msg = 'Not connected.\n Verify your Network.';
							}else if (xhr.status == 404) {
								msg = "Page not found!";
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
							localStorage.clear();
							MainApp.alertErrorBasic(msg);
						}
					}); // end of  xhr = $.ajax(
				}catch(e){
					MainApp.unblockUI();
					MainApp.alertErrorBasic(e);
				}
			} // (End Of) => init_get_emp_photo:function(empid,filename,dt_uuid)
			
			,init_data_table:function(){
				try{
					  dt_user = $(table_name).DataTable({
						responsive: true
						,Destroy:true
						,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
						,"order": [[TBLRow_IDX_USER_NAME,'asc']]
						,columns:[
							{ data: "action", title: "<b>ACTION</b>"}
							,{ data: "username", title: "<b>USER NAME</b>"}
							,{ data: "employee_name", title: "<b>EMPLOYEE NAME</b>"}
							,{ data: "branch_location", title: "<b>BRANCH<br />LOCATION</b>"}
							,{ data: "last_login", title: "<b>LAST<br />LOGIN</b>"}
							,{ data: "last_longin_attempt", title: "<b>LAST<br />FAILED LOGIN</b>"}
							,{ data: "user_id", title: "<b>USER_ID</b>"}
							,{ data: "uuid", title: "<b>UUID</b>"} 
							,{ data: "tmp_photo_path", title: "<b>TMP_PHOTO_PATH</b>"} 
						]
						,columnDefs:[
							{
								targets:[TBLRow_IDX_ACTION],
								width: 60, 
								searchable:false,orderable: false,
								render: function(data, type, full, meta){
									var retHtml = '';
									if(full.user_id == "{{$cur_user_id}}"){
										retHtml = "<a href='javascript:;' class='btn btn-sm btn-clean btn-icon'  title='Edit details'>" + 
												"	<i class='far fa-edit text-lightgray icon-md' style='cursor:not-allowed;'></i>" + 
												"</a>" + 
												"<a href='javascript:;' class='btn btn-sm btn-clean btn-icon' title='Reset Password'>" + 
												"	<i class='fas fa-user-lock text-lightgray icon-md' style='cursor:not-allowed;'></i>" + 
												"</a>";
									}else{
										retHtml = "<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-Edit'  title='Edit details'>" + 
												"	<i class='far fa-edit text-warning icon-md'></i>" + 
												"</a>" + 
												"<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-Reset' title='Reset Password'>" + 
												"	<i class='fas fa-user-lock text-info icon-md'></i>" + 
												"</a>";
									}		
									return retHtml;
								}
							}
							,{ 
								targets: [TBLRow_IDX_USER_NAME],width: 200,
								render: function(data, type, full, meta){
									let html = "";
									if(full.avatar != ""){
										html = '<img src="{{url('/')}}/storage/public/images/user/' + full.user_id + '/' + full.avatar  + '" width="32" height="32" />';
									}else{
										html = '<img src="{{url('/')}}/storage/public/avatar.png" width="32" height="32" />';
									}
									return  html + " " + data;
								}
							}
							,{ targets: [TBLRow_IDX_EMPLOYEE_NAME],width: 350 }
							,{ targets: [TBLRow_IDX_BRANCH_LOCATION],width: 200 }
							,{ targets: [TBLRow_IDX_LAST_LOGIN],width: 280 }
							,{ targets: [TBLRow_IDX_LAST_FAILED_LOGIN],width: 200 }
					        ,{ targets: [TBLRow_IDX_USER_ID ,TBLRow_IDX_UUID,TBLRow_IDX_TMP_PHOTO_PATH], visible: false,searchable:false,"orderable": false }
						]
					 }); // (End Of) => dt_user.DataTable
					 
					 dt_user.columns.adjust().draw();
				}catch(e){
					MainApp.alertErrorBasic(e);
				}
			} // (End Of) => init_data_table:function()
			
			,force_update_display_and_data:function(pUserID){
				AppUtility.LoadingOverlayHideObject("body");
				
				if(pUserID != ""){
					jQuery("#text_search_{{$ObjectSuffix}}").val("");
					index_role.init_search();
				}
			} // (End Of) => force_update_display_and_data:function(pUserID)
			
			,init_search:function(){
				try{
					if(search_lookup==1){return;}
					search_lookup=1;
					if (xhr && xhr.readystate != 4) {xhr.abort();}
					MainApp.blockUI();
					xhr = $.ajax({
						type: "post",
						url: "{{url('/')}}/administration/user", 
						data: {
						    _token: "{{ csrf_token() }}"
							,username:$("#text_user_name_{{$ObjectSuffix}}").val().trim()
							,emp_name:$("#text_emp_name_{{$ObjectSuffix}}").val().trim()
						},
						success:function(response){
							search_lookup=0;
							MainApp.unblockUI();
							index_user.fill_data_to_DataTable(response.rsList);
						}
						,error: function(xhr, exception,errorThrown){
							search_lookup=0;
							MainApp.unblockUI();
							var msg = '';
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
			} // (End of) => init_search:function()
			
			,fill_data_to_DataTable:function(rs){
				 dt_user
					 .search( '' )
					 .columns().search( '' )
					 .clear()
					 .draw();
				dt_user.rows.add( rs ).draw( true );
			} //(End Of) => fill_data_to_DataTable:function()
			
			,open_new_window_for_user_entry:function(pAction,pUserID){
				var WindowWidth =  jQuery(window).width();
				var WindowHeight =  jQuery(window).height();
				if(WindowWidth>650){WindowWidth = WindowWidth / 2;}
				
				var role_id = jQuery("#hidden_role_id_{{$ObjectSuffix}}").val();
				var form = document.createElement("form");
				form.setAttribute("method", "post");
				if(pAction=="new"){
					form.setAttribute("action", "{{url('/')}}/administration/user/new");
				}else{
					form.setAttribute("action", "{{url('/')}}/administration/user/update");
				}
				form.setAttribute("target", "view");
				
				var hiddenField_token = document.createElement("input"); 
				hiddenField_token.setAttribute("type", "hidden");
				hiddenField_token.setAttribute("name", "_token");
				hiddenField_token.setAttribute("value", "{{ csrf_token() }}");
				form.appendChild(hiddenField_token);
				
				var hiddenField_form_action = document.createElement("input"); 
				hiddenField_form_action.setAttribute("type", "hidden");
				hiddenField_form_action.setAttribute("name", "form_action");
				hiddenField_form_action.setAttribute("value", "initialize");
				form.appendChild(hiddenField_form_action);
				
				var hiddenField_role_code = document.createElement("input"); 
				hiddenField_role_code.setAttribute("type", "hidden");
				hiddenField_role_code.setAttribute("name", "user_id");
				hiddenField_role_code.setAttribute("value", pUserID);
				form.appendChild(hiddenField_role_code);
				
				document.body.appendChild(form);
				
				// Call JS Function to block the parent HTML Object by Overlay
				AppUtility.LoadingOverlayTextDisplay("body","Please close the pop-up window!");
				
				try{
					// Fixes dual-screen position                         Most browsers      Firefox
					var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : screen.left;
					var dualScreenTop = window.screenTop != undefined ? window.screenTop : screen.top;

					var width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
					var height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;

					var left = ((width / 2) - (WindowWidth / 2)) + dualScreenLeft;
					var top = ((height / 2) - (WindowHeight / 2)) + dualScreenTop;
					
					popup_windows[popup_windows_cnt] = window.open('', 'view', 'location=no,height=' + WindowHeight + ',width=' + WindowWidth + ',scrollbars=no,status=no, top=' + top + ', left=' + left);
				}catch(e){
					popup_windows[popup_windows_cnt] =  window.open('', 'view','location=no,height=' + WindowHeight + ',width=' + WindowWidth + ',scrollbars=no,status=no');
				}
				
				form.submit();
				try{
				    // Puts focus on the newWindow
				    if (window.focus) {
				        popup_windows[popup_windows_cnt].focus();
				    }
				}catch(e){}
				
				try{form.remove();}catch(e){}
				popup_windows_cnt++;
			} // (End of ) => open_new_window_for_user_entry:function(pAction,pUserID)
			
			
		}; // End of return
	}(); // End of var index_user = function()
</script>
<script type="text/javascript">
	index_user.init("{{$ObjectSuffix}}","{{ csrf_token() }}");
	try{
		document.title = "{{ config('app.project_name') }} | User Summary";
		$("#hidden_page_load").val("user");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>


