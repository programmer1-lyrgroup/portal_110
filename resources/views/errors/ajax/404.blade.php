<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}" id="kt_subheader">
    <div class="{{ Metronic::printClasses('subheader-container', false) }} d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-1">
            <h5 class="text-dark font-weight-bold my-2 mr-5">
                Page not Found!
            </h5>
        </div>
    </div>
</div>
<div class="d-flex flex-column-fluid">
	<div class="{{ Metronic::printClasses('content-container', false) }}">
		<div class="row">
	 		<!--begin::Main-->
			<div class="d-flex flex-column flex-root">
				<!--begin::Error-->
				<div class="error error-3 d-flex flex-row-fluid bgi-size-cover bgi-position-center" style="background-image: url({{ asset('media/error/bg3.jpg') }});">
					<!--begin::Content-->
					<div class="px-10 px-md-30 py-10 py-md-0 d-flex flex-column justify-content-md-center">
						<h1 class="error-title text-stroke text-transparent">404</h1>
						<p class="display-4 font-weight-boldest text-white mb-12">How did you get here</p>
						<p class="font-size-h1 font-weight-boldest text-dark-75">Sorry we can't seem to find the page you're looking for.</p>
						<p class="font-size-h4 line-height-md">There may be a misspelling in the URL entered,or the page you are looking for may no longer exist.</p>
					</div>
					<!--end::Content-->
				</div>
				<!--end::Error-->
			</div>
			<!--end::Main-->
		</div>
	</div>
</div>