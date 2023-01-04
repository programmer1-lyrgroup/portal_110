<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/General/Settings-2.svg','svg-icon-lg') }}<mark>Role</mark> Management</label>
		</div> 
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button 
				type="button" id="href_new_{{$ObjectSuffix}}" class="btn btn-sm btn-success mr-2"
				onclick="index_role.open_new_window_for_role_entry('new','');"
			>
				<i class="la la-plus"></i> New
			</button>
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
		<div class="card card-custom">
			<div class="card-header">
				<div class="form-group row col-lg-12 col-md-12 col-sm-12 p-4" style="margin-bottom: 4px;">
					<div class="col-lg-3 col-md-6 col-sm-12">
						<label class="col-form-label">Search:</label>
						<div class="input-group">
							<input type="text" id="text_search_{{$ObjectSuffix}}" placeholder="Search" maxlength="100" class="form-control" />
							<div class="input-group-append">
								<button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary" ><i class="fas fa-search icon-lg"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body">
				<!--begin: Datatable-->
				<table class="table table-bordered table-hover table-checkable nowrap" style="width:100%" id="dt_index_{{$ObjectSuffix}}">
					<thead>
						<tr>
							<th>ACTION</th>
							<th>LINK USER</th>
							<th>ROLE CODE</th>
							<th>ROLE NAME</th>
							<th>DATE MODIFIED</th>
							<th>RESPONSIBLE</th>
							<th>UUID</th>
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

<div class="modal fade" id="div_modal_users_list_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header violet p-4">
                <h5 class="modal-title" id="h5_modal_title_{{$ObjectSuffix}}">Modal Title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
				<table class="table table-bordered table-hover table-checkable nowrap" style="width:100%" id="dt_modal_users_list_{{$ObjectSuffix}}">
					<thead>
						<tr>
							<th>USER NAME</th>
							<th>EMPLOYEENAME</th>
							<th>EMAIL</th>
							<th>POSITION</th>
						</tr>		
					</thead>
					<tbody></tbody>
				</table>
            </div>
            <div class="modal-footer  p-3">
                <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close</button>
            </div>
        </div>
    </div>
</div>
 
<script type="text/javascript">
	"use strict";
	var index_role = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		var xhr;
		var search_lookup = 0;
		var ObjectSuffix;
		var CSRF_token;
		var table_name;
		var dt_role;
		var dt_modal_users_list;
		
		var TBLRow_IDX_username = 0, TBLRow_IDX_employee_name = 1, TBLRow_IDX_email = 2, TBLRow_IDX_position = 3;
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		
		return{
			init:function(pObjectSuffix,pCSRF_token){
				ObjectSuffix = pObjectSuffix;
				CSRF_token = pCSRF_token;
				table_name = '#dt_index_{{$ObjectSuffix}}';		
				
				jQuery("#button_search_{{$ObjectSuffix}}").click(function(e){
					e.preventDefault();
					index_role.init_search();
				});
				
				jQuery("#text_search_{{$ObjectSuffix}}").keypress(function(e){
					if(e.keyCode == 13){
						e.preventDefault();
						index_role.init_search();
					}
				});
				
				index_role.init_data_table();
				index_role.init_data_table_action_buttons();
				index_role.init_modal_users_list();
				index_role.init_dt_modal_users_list();
				
				index_role.init_search();
			} // End of init:function(pObjectSuffix,pCSRF_token)
			
			,init_dt_modal_users_list:function(){
				try{
					dt_modal_users_list = jQuery("#dt_modal_users_list_{{$ObjectSuffix}}").DataTable({
						responsive: true
						,Destroy:true
						,columns:[
							{ data: "username", title: "<b>USER NAME</b>"}
							,{ data: "employee_name", title: "<b>EMPLOYEE NAME</b>"}
							,{ data: "email", title: "<b>EMAIL</b>"}
							,{ data: "position", title: "<b>POSITION</b>"}
						]
						,columnDefs:[
							{ targets: [TBLRow_IDX_username],width: 150 }
							,{ targets: [TBLRow_IDX_employee_name],width: 150 }
							,{ targets: [TBLRow_IDX_email],width: 300 }
							,{ targets: [TBLRow_IDX_position],width: 300 }
						]
					}); // (End Of) => dt_role.DataTable
					dt_role.columns.adjust().draw();
					
					var list_wrapper =jQuery("#dt_modal_users_list_{{$ObjectSuffix}}_wrapper");
					var div_row = $(list_wrapper).children();
					try{jQuery(div_row[0]).attr("style", "margin-left:0px");}catch(e){}
					try{jQuery(div_row[1]).attr("style", "overflow:auto;height:290px;");}catch(e){}
					try{jQuery(div_row[2]).attr("style", "margin-left:0px;margin-top:10px");}catch(e){}
					try{jQuery('select',div_row[0]).attr("disabled", "disabled"); }catch(e){}
					try{jQuery("#dt_modal_users_list_{{$ObjectSuffix}}_length").hide(); }catch(e){}
				}catch(e){
					MainApp.alertErrorBasic(e);
				}
			} // (End Of) => init_dt_modal_users_list:function()
			
			,init_modal_users_list:function(){
				jQuery("#div_modal_users_list_{{$ObjectSuffix}}").modal({
					  backdrop:"static"
					  ,keyboard:true
					  ,focus:true
					  ,show:false
				});
			} // (End Of) => init_modal_users_list:function()
			
			,init_data_table_action_buttons:function(){
				jQuery(table_name + " tbody").on('click',"a.btn-Edit", function(e){
					var nRow = jQuery(this).parents('tr')[0];
					var aData = dt_role.row( nRow ).data();
					var UUID  = aData["UUID"];
					var GROLECODE = aData["GROLECODE"];
					
					index_role.open_new_window_for_role_entry("update",GROLECODE);
				}); // (End Of) => jQuery(table_name + " tbody").on('click',"a.btn-Edit", function (e)
				
				jQuery(table_name + " tbody").on('click',"a.btn-ShowUser", function(e){
					try{
						var nRow = jQuery(this).parents('tr')[0];
						var aData = dt_role.row( nRow ).data();
						var UUID = aData["UUID"];
						var GROLECODE = aData["GROLECODE"];
						var ROLENAME = aData["ROLENAME"];
						if (xhr && xhr.readystate != 4) {xhr.abort();}
						MainApp.blockUI();
						xhr = $.ajax({
							type: "post",
							url: "{{url('/')}}/administration/role/get_users_list", 
							data: {
							    _token: "{{ csrf_token() }}"
								,GROLECODE:GROLECODE
							},
							success:function(response){
								dt_modal_users_list
									 .search( '' )
									 .columns().search( '' )
									 .clear()
									 .draw();
								dt_modal_users_list.rows.add( response.rs ).draw( true );
								
								MainApp.unblockUI();
								jQuery("#h5_modal_title_{{$ObjectSuffix}}").html(GROLECODE + "-[ " + ROLENAME + " ]");
								jQuery("#div_modal_users_list_{{$ObjectSuffix}}").modal('toggle');
							}
							,error: function(xhr, exception,errorThrown){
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
								MainApp.alertErrorBasic(msg);
							}
						}); // end of  xhr = $.ajax(
					}catch(e){
						MainApp.unblockUI();
						MainApp.alertErrorBasic(e);
					}
				});
			} // (End of) => init_data_table_action_buttons:function()
			
			,force_update_display_and_data:function(pUpdatedRoleCode){
				AppUtility.LoadingOverlayHideObject("body");
				
				if(pUpdatedRoleCode !=""){
					jQuery("#text_search_{{$ObjectSuffix}}").val("");
					index_role.init_search();
				}
			} // (End Of) => force_update_display_and_data:function(pUpdatedRoleCode)
			
			,init_search:function(){
				try{
					if(search_lookup==1){return;}
					search_lookup=1;
					if (xhr && xhr.readystate != 4) {xhr.abort();}
					MainApp.blockUI();
					xhr = $.ajax({
						type: "post",
						url: "{{url('/')}}/administration/role", 
						data: {
						    _token: "{{ csrf_token() }}"
							,search:jQuery("#text_search_{{$ObjectSuffix}}").val().trim()
						},
						success:function(response){
							search_lookup=0;
							MainApp.unblockUI();
							index_role.fill_data_to_DataTable(response.rsList);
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
				 dt_role
					 .search( '' )
					 .columns().search( '' )
					 .clear()
					 .draw();
				dt_role.rows.add( rs ).draw( true );
			} //(End Of) => fill_data_to_DataTable:function()
			
			,init_data_table:function(){
				var TBLRow_IDX_ACTION = 0, TBLRow_IDX_LINK_USER = 1, TBLRow_IDX_GROLECODE = 2;
				var TBLRow_IDX_ROLENAME = 3,TBLRow_IDX_LASTUPDATE = 4,TBLRow_IDX_UPDATEDBY = 5,TBLRow_IDX_UUID = 6;		
				try{
					  dt_role = jQuery(table_name).DataTable({
						responsive: true
						,Destroy:true
						,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
						,"order": [[TBLRow_IDX_GROLECODE,'asc']]
						,columns:[
							{ data: "ACTION", title: "<b>ACTION</b>"}
							,{ data: "LINK_USER", title: "<b>LINK USER</b>"}
							,{ data: "GROLECODE", title: "<b>ROLE CODE</b>"}
							,{ data: "ROLENAME", title: "<b>ROLE NAME</b>"}
							,{ data: "LASTUPDATE", title: "<b>DATE MODIFIED</b>"}
							,{ data: "UPDATEDBY", title: "<b>RESPONSIBLE</b>"}
							,{ data: "UUID", title: "<b>UUID</b>"}
						]
						,columnDefs: [
							{
								targets:[TBLRow_IDX_ACTION],
								width: 30, 
								searchable:false,orderable: false,
								render: function(data, type, full, meta){
									return  "	<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-Edit' title='Edit details'>" + 
											"		<i class='far fa-edit text-warning icon-md'></i>" + 
											"	</a>" + 
											"	<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-ShowUser' title='Show User'>" + 
											"		<i class='fas fa-users-cog text-primary icon-md'></i>" + 
											"	</a>";
								}
							}
							,{ 
								targets: [TBLRow_IDX_LINK_USER],width: 50,
								render: function(data, type, full, meta){
									return (data==0?"":data);
								}
							}
							,{ targets: [TBLRow_IDX_GROLECODE],width: 150 }
							,{ targets: [TBLRow_IDX_LASTUPDATE],width: 150 }
							,{ targets: [TBLRow_IDX_UPDATEDBY],width: 300 }
							,{ targets: [TBLRow_IDX_UUID],width: 0,class:"hide_column",searchable:false,orderable: false }
						]
						
					 }); // (End Of) => dt_role.DataTable
					 dt_role.columns.adjust().draw();
				}catch(e){
					MainApp.alertErrorBasic(e);
				}
			} // (End Of) => init_data_table:function()
			
			,open_new_window_for_role_entry:function(pAction,pRoleCode){
				let WindowWidth =  jQuery(window).width();
				let WindowHeight =  jQuery(window).height();
				if(WindowWidth>650){WindowWidth = WindowWidth / 2;}
				
				let role_id = jQuery("#hidden_role_id_{{$ObjectSuffix}}").val();
				let form = document.createElement("form");
				form.setAttribute("method", "post");
				if(pAction=="new"){
					form.setAttribute("action", "{{url('/')}}/administration/role/new");
				}else{
					form.setAttribute("action", "{{url('/')}}/administration/role/update");
				}
				form.setAttribute("target", "view");
				
				let hiddenField_token = document.createElement("input"); 
				hiddenField_token.setAttribute("type", "hidden");
				hiddenField_token.setAttribute("name", "_token");
				hiddenField_token.setAttribute("value", "{{ csrf_token() }}");
				form.appendChild(hiddenField_token);
				
				let hiddenField_form_action = document.createElement("input"); 
				hiddenField_form_action.setAttribute("type", "hidden");
				hiddenField_form_action.setAttribute("name", "form_action");
				hiddenField_form_action.setAttribute("value", "initialize");
				form.appendChild(hiddenField_form_action);
				
				let hiddenField_role_code = document.createElement("input"); 
				hiddenField_role_code.setAttribute("type", "hidden");
				hiddenField_role_code.setAttribute("name", "role_code");
				hiddenField_role_code.setAttribute("value", pRoleCode);
				form.appendChild(hiddenField_role_code);
				
				document.body.appendChild(form);
				
				// Call JS Function to block the parent HTML Object by Overlay
				AppUtility.LoadingOverlayTextDisplay("body","Please close the pop-up window!");
				
				try{
					// Fixes dual-screen position                         Most browsers      Firefox
					let dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : screen.left;
					let dualScreenTop = window.screenTop != undefined ? window.screenTop : screen.top;

					let width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
					let height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;

					let left = ((width / 2) - (WindowWidth / 2)) + dualScreenLeft;
					let top = ((height / 2) - (WindowHeight / 2)) + dualScreenTop;
					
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
			} // (End of ) => open_new_window_for_role_entry:function()
			
		}; // End of return
	}(); // End of var index_role = function()
</script>
<script type="text/javascript">
	index_role.init("{{$ObjectSuffix}}","{{ csrf_token() }}");
	try{
		document.title = "{{ config('app.project_name') }} | Role Management";
		jQuery("#hidden_page_load").val("role_management");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>