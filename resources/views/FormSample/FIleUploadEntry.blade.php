<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">								
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center">
			<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Layout/Layout-grid.svg','svg-icon-lg') }}<mark>File Upload Sample Entry</mark></label>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<button type="button" class="btn btn-sm btn-danger mr-2"
				onclick="javascript:MainApp.setPage(this);"
				attr-href="{{url('/')}}/FormSample/FileUpload">  
				<i class="flaticon2-back-1 icon-lg"></i> Back 
			</button>
		</div>
		<!--end::Toolbar-->
	</div>				
</div>
<div class="d-flex flex-column-fluid">
	<div class="container">
        <div class="card card-custom gutter-b">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Uppy File Upload Examples</h3>
                </div>
            </div>
            <form class="form" id="form_entry">
                <div class="row mb-12">
                    <div class="col-lg-12">
                        <!--begin::Card-->
                        <div class="card card-custom card-stretch">
                            <div class="card-body">
                                <div class="uppy" id="kt_uppy_2">
                                    <div class="uppy-dashboard"></div>
                                    <div class="uppy-progress"></div>
                                </div>
                            </div>
                        </div>
                        <!--end::Card-->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<link href="{{ asset(config('layout.resources.css_uppy')) }}" rel="stylesheet" type="text/css"/>
<script src="{{ asset(config('layout.resources.js_uppy')) }}" type="text/javascript"></script>
<script>
"use strict";
// Class definition
var KTUppy = function () {
	const Tus = Uppy.Tus;


	// to get uppy companions working, please refer to the official documentation here: https://uppy.io/docs/companion/
	const Dashboard = Uppy.Dashboard;


	let initUppy2 = function(){
		let id = '#kt_uppy_2';
		let options = {
			proudlyDisplayPoweredByUppy: false,
			target: id,
			inline: true,
			replaceTargetContent: true,
			showProgressDetails: true,
			note: 'Images and video only, 2–3 files, up to 1 MB',
			height: 470,
			metaFields: [
				{ id: 'name', name: 'Name', placeholder: 'file name' },
				{ id: 'caption', name: 'Caption', placeholder: 'describe what the image is about' }
			],
			browserBackButtonClose: true
		}

		let uppyDashboard = Uppy.Core({
			autoProceed: true,
			restrictions: {
				maxFileSize: 1000000, // 1mb
				maxNumberOfFiles: 5,
				minNumberOfFiles: 1,
				allowedFileTypes: ['image/*', 'video/*']
			}
		});

		uppyDashboard.use(Dashboard, options);
		uppyDashboard.use(Tus, { endpoint: 'https://master.tus.io/files/' });
	}
 
	return {
		// public functions
		init: function() {
			initUppy2();

			setTimeout(function() {
				swal.fire({
					"title": "Notice",
					"html": "Uppy demos uses <b>https://master.tus.io/files/</b> URL for resumable upload examples and your uploaded files will be temporarely stored in <b>tus.io</b> servers.",
					"type": "info",
					"buttonsStyling": false,
					"confirmButtonClass": "btn btn-primary",
					"confirmButtonText": "Ok, I understand",
					"onClose": function(e) {
						console.log('on close event fired!');
					}
				});
			}, 2000);
		}
	};
}();

KTUtil.ready(function() {
	KTUppy.init();
});

    
</script>