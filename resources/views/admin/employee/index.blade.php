<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>Employee</mark> Summary</label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button"
				@if($Employee_New == 0) 
					class="btn btn-sm btn-secondary  mr-2"
					disabled="disabled" 
				@else
					class="btn btn-sm btn-success mr-2"
					onclick="javascript:MainApp.setPage(this);" 
					attr-href="{{url('/')}}/administration/employee/new"
				@endif 
				>
				<i class="la la-plus"></i> New
			</button>
			<div class="btn-group btn-group-sm">
				<button type="button" class="btn btn-sm btn-primary">
					{{ Metronic::getSVG('media/svg/icons/Shopping/Settings.svg','svg-icon-md') }} Tools
				</button>
				<button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
				<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
					<ul class="nav nav-hover flex-column">
						<li class="nav-item">
							<a href="javascript:void(0);" 
								@if($Employee_ExportToExcel == 1)
									id="href_excel_{{$ObjectSuffix}}" class="nav-link"
								@else
									class="nav-link disabled" aria-disabled="true"
								@endif
							>
								<i class="far fa-file-excel icon-lg text-success mr-2"></i>
								<span class="nav-text">Export to Excel</span>
							</a>
						</li>
						<div class="dropdown-divider"></div>
						<li class="nav-item">
							<a href="javascript:void(0);" 
								@if($Employee_PrintInPDF == 1)
									id="href_pdf_{{$ObjectSuffix}}" class="nav-link"
								@else
									class="nav-link disabled" aria-disabled="true"
								@endif
							>
								<i class="fas fa-file-pdf icon-lg text-danger mr-2"></i>
								<span class="nav-text"> PDF</span>
							</a>
						</li>
					</ul>
				</div>
			</div>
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
						<label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}">Date Created:</label>
						<div class='input-group' id='div_date_range_{{$ObjectSuffix}}'>
							<div class="input-group-append">
								<span class="input-group-text">
									<i class="la la-calendar-check-o icon-lg"></i>
								</span>
							</div>
							<input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" readonly="readonly" value="{{$date_from}} - {{$date_to}}" placeholder="Select date range" />
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-12">
						<label class="col-form-label" for="text_emp_name_{{$ObjectSuffix}}">Employee Name:</label>
						<div class="input-group">
							<input type="text" id="text_emp_name_{{$ObjectSuffix}}" placeholder="Employee Name" value="{{$emp_name}}" maxlength="100" class="form-control" />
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
							<th></th>
							<th>LAST NAME</th>
							<th>FIRST TNAME</th>
							<th>MIDDLE NAME</th>
							<th>GENDER</th>
							<th>POSITION</th>
							<th>STATUS</th>
							<th>LASTUPDATE</th>
							<th>RESPONSIBLE</th>
							<th>EMPID</th>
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
{{-- BladeView - Comment
<script type="text/javascript">
	// ********************************************************************
	// Get single script
	// ********************************************************************
	/* // Get single script
		$.getScript("{{url('/')}}/custom/js/admin/employee/index_empoyee.js")
		.done(function( script, textStatus ) {
			index_empoyee.init("{{$ObjectSuffix}}","{{ csrf_token() }}","{{url('/')}}","{{$cur_datetime}}","{{$start_date}}","{{$date_from}}","{{$date_to}}","{{$max_date}}");
			try{
				document.title = "{{ config('app.project_name') }} | Employee Summary";
				$("#hidden_page_load").val("employee");
			}catch(e){MainApp.alertErrorBasic(e);}
		})
		.fail(function( jqxhr, settings, exception ) {
			MainApp.alertErrorBasic(jqxhr);
		});
	*/
	// ********************************************************************
	// (End Of) => Get single script
	// ********************************************************************
</script>
--}}
<script type="text/javascript">
	$( document ).ready(function() {
		// ********************************************************************
		// To Get multiple script
		// ********************************************************************
		$.when(
			$.getScript("{{url('/')}}/custom/js/in_house/admin/employee/index_employee.js"),
			$.Deferred(function( deferred ){
				$( deferred.resolve );
			})
		).done(function(){
			let config = {
				csrf_token: "{{ csrf_token() }}"
				,object_suffix: "{{$ObjectSuffix}}"
				,base_url: "{{url('/')}}"
				,cur_date_time: "{{$cur_datetime}}"
				,start_date: "{{$date_from}}"
				,date_to: "{{$date_to}}"
				,max_date: "{{$max_date}}"
			};
			
			index_employee.init(config);
			try{
				document.title = "{{ config('app.project_name') }} | Employee Summary";
				$("#hidden_page_load").val("employee");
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