<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark>Customer</mark> Summary</label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" id="href_new_{{$ObjectSuffix}}" 
				@if($Customer_New == 0) 
					class="btn btn-sm btn-secondary  mr-2"
					disabled="disabled" 
				@else
					class="btn btn-sm btn-success mr-2"
					onclick="javascript:MainApp.setPage(this);" 
					attr-href="{{url('/')}}/{{$Mod_App}}/Administration/File/Customer/new"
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
					<div class="col-lg-3 col-md-6 col-sm-12">
						<label class="col-form-label" for="text_Customer_name_{{$ObjectSuffix}}">Customer Name:</label>
						<div class="input-group">
							<input type="text" id="text_customer_name_{{$ObjectSuffix}}" value="{{$customer_name}}" placeholder="Customer Name" maxlength="60" class="form-control" />
							<div class="input-group-append">
								<button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary" ><i class="fas fa-search icon-lg"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body">
				<!--begin: Datatable -->
				<table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_index_{{$ObjectSuffix}}">
					<thead>
						<tr>
							<th>ACTION</th>
							<th>CUSTOMER</th>
							<th>ADDRESS</th>
							<th>EMAIL</th>
							<th>MOBILE #</th>
							<th>TEL. #</th>
							<th>customer_id</th>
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

<script type="text/javascript">
	"use strict";
	var index_customer = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		let xhr;
		let search_lookup = 0;
		let ObjectSuffix;
		let CSRF_token;
		let table_name;
		let dt_customer;
		
		let TBLRow_IDX_ACTION = 0, TBLRow_IDX_CUSTOMER = 1, TBLRow_IDX_ADDRESS = 2;
		let TBLRow_IDX_EMAIL = 3, TBLRow_IDX_MOBILE = 4, TBLRow_IDX_TEL_NO = 5, TBLRow_IDX_customer_id = 6, TBLRow_IDX_UUID = 7;
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		
		return{
			init:function(pObjectSuffix,pCSRF_token){
				ObjectSuffix = pObjectSuffix;
				CSRF_token = pCSRF_token;
				table_name = '#dt_index_{{$ObjectSuffix}}';	
				
				// Hide the StickyToolbar
				MainApp.hide_APP_StickyToolbar();
				
				$("#button_search_{{$ObjectSuffix}}").click(function(e){
					e.preventDefault();
					index_customer.init_search();
				});
				
				$("#text_Customer_name_{{$ObjectSuffix}}").keypress(function(e){
					if(e.keyCode == 13){
						e.preventDefault();
						index_customer.init_search();
					}
				});
				
				$("#text_emp_name_{{$ObjectSuffix}}").keypress(function(e){
					if(e.keyCode == 13){
						e.preventDefault();
						index_customer.init_search();
					}
				});
				
				index_customer.init_data_table();
				index_customer.init_data_table_action_buttons();
				index_customer.init_search();
				
			} // End of init:function(pObjectSuffix,pCSRF_token)
			
			,init_data_table:function(){
				try{
					  dt_customer = $(table_name).DataTable({
						responsive: true
						,Destroy:true
						,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
						,"order": [[TBLRow_IDX_CUSTOMER,'asc']]
						,columns:[
							{ data: "action", title: "<b>ACTION</b>"}
							,{ data: "customer", title: "<b>CUSTOMER</b>"}
							,{ data: "address", title: "<b>ADDRESS</b>"}
							,{ data: "email", title: "<b>EMAIL</b>"}
							,{ data: "mobileno", title: "<b>MOBILE #</b>"}
							,{ data: "telno", title: "<b>TEL. #</b>"}
							,{ data: "customer_id", title: "<b>customer_id</b>"}
							,{ data: "uuid", title: "<b>UUID</b>"}
						]
						,columnDefs:[
							{
								targets:[TBLRow_IDX_ACTION],
								width: 25, 
							    'max-width': 25,
								searchable:false,orderable: false,
								render: function(data, type, full, meta){
									let retHtml = '';
									retHtml = "<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-Edit'  title='Edit details'>" + 
												"	<i class='far fa-edit text-warning icon-md'></i>" + 
												"</a>";	
									return retHtml;
								}
							}
							,{ targets: [TBLRow_IDX_CUSTOMER],width: 300 }
							,{ targets: [TBLRow_IDX_ADDRESS],width: 400 }
							,{ targets: [TBLRow_IDX_EMAIL],width: 150 }
							,{ targets: [TBLRow_IDX_MOBILE],width: 150 }
							,{ targets: [TBLRow_IDX_TEL_NO],width: 150 }
							,{ targets: [TBLRow_IDX_customer_id ,TBLRow_IDX_UUID], visible: false,searchable:false,"orderable": false }
						]
					 }); // (End Of) => dt_customer.DataTable
					 
					 dt_customer.columns.adjust().draw();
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
					if(xhr && xhr.readystate != 4) {xhr.abort();}
					MainApp.blockUI();
					xhr = $.ajax({
						type: "post",
						url: "{{url('/')}}/{{$Mod_App}}/Administration/File/Customer", 
						data: {
						    _token: "{{ csrf_token() }}"
							,customer_name:$("#text_customer_name_{{$ObjectSuffix}}").val().trim()
						},
						success:function(response){
							search_lookup=0;
							MainApp.unblockUI();
							index_customer.fill_data_to_DataTable(response.rsList);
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
			} // (End of) => init_search:function()
			
			,fill_data_to_DataTable:function(rs){
				 dt_customer
					 .search( '' )
					 .columns().search( '' )
					 .clear()
					 .draw();
				dt_customer.rows.add( rs ).draw( true );
			} //(End Of) => fill_data_to_DataTable:function()
			
			,init_data_table_action_buttons:function(){
				jQuery(table_name + " tbody").on('click',"a.btn-Edit", function(e){
					var nRow = jQuery(this).parents('tr')[0];
					var aData = dt_customer.row( nRow ).data();
					
					var attr_href = document.createAttribute("attr-href"); attr_href.value = "{{url('/')}}/{{$Mod_App}}/Administration/File/Customer/update";            
					var attr_onclick = document.createAttribute("onclick"); attr_onclick.value = "javascript:MainApp.setPage(this);";
					var attr_token2 = document.createAttribute("attr-token2"); attr_token2.value = aData.customer_id;
					
					var anchor = document.createElement("a");
					anchor.setAttributeNode(attr_href);            
					anchor.setAttributeNode(attr_onclick);   
					anchor.setAttributeNode(attr_token2);            					
					document.body.appendChild(anchor);
					anchor.click();
					anchor.remove();
				}); // (End Of) => jQuery(table_name + " tbody").on('click',"a.btn-Edit", function (e)
			} // (End Of) => init_data_table_action_buttons:function()
			
		}; // End of return
	}(); // End of var index_customer = function()
</script>
<script type="text/javascript">
	index_customer.init("{{$ObjectSuffix}}","{{ csrf_token() }}");
	try{
		document.title = "{{ config('app.project_name') }} | Customer Summary";
		$("#hidden_page_load").val("customer");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>


