<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5"><i class="flaticon-upload"></i><mark>File Upload</mark> Sample</label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" 
				id="href_upload_files"
				class="btn btn-sm btn-success mr-2"
				onclick="javascript:MainApp.setPage(this);" 
				attr-href="{{url('/')}}/FormSample/FileUpload/FormUploader"
			>
				<i class="flaticon-upload-1"></i> Upload Files
			</button>
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
        <div class="card card-custom card-sticky">
            <div class="card-header" id="kt_card_header">
				<div class="form-group row col-lg-12 col-md-12 col-sm-12 p-4" style="margin-bottom: 4px;">
					<div class="col-lg-3 col-md-6 col-sm-12">
						<label class="col-form-label" for="text_file">File:</label>
						<div class="input-group">
							<input type="text" id="text_file" placeholder="File" maxlength="100" class="form-control" />
							<div class="input-group-append">
								<button type="button" id="button_search" class="btn btn-primary" ><i class="fas fa-search icon-lg"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
            <div class="card-body">

            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	"use strict";
	var index_file_upload = function(){
		// ----------------------------------------------------------------------------------------------
		// -- Namespace Global Variable
		// ----------------------------------------------------------------------------------------------
		let xhr;
		let CSRF_token;

		
		// ----------------------------------------------------------------------------------------------
		// -- (End of) Namespace Global Variable
		// ----------------------------------------------------------------------------------------------

		return{
			init:function(pCSRF_token){
				CSRF_token = pCSRF_token;
				

			} // End of init:function(pObjectSuffix,pCSRF_token)
		}; // End of return
	}(); // End of var index_file_upload = function()
</script>

<script type="text/javascript">
	index_file_upload.init("{{ csrf_token() }}");
	
	try{
		document.title = "{{ config('app.project_name') }} | FileUpload Summary";
		$("#hidden_page_load").val("FileUpload");
	}catch(e){MainApp.alertErrorBasic(e);}
</script>