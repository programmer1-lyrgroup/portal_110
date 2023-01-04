<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}" id="kt_subheader">
    <div class="{{ Metronic::printClasses('subheader-container', false) }} d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-1">
			<div class="d-flex align-items-center">
				<label class="text-dark h5">{{ Metronic::getSVG('media/svg/icons/Design/Layers.svg','svg-icon-lg') }}<mark>Dashboard</mark></label>
			</div>
        </div>
    </div>
</div>
<div class="d-flex flex-column-fluid">
	<div class="{{ Metronic::printClasses('content-container', false) }}">
		<div class="row">
	        <div class="col-lg-6 col-xxl-4">
	            @include('pages.widgets._widget-1', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-lg-6 col-xxl-4">
	            @include('pages.widgets._widget-2', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-lg-6 col-xxl-4">
	            @include('pages.widgets._widget-3', ['class' => 'card-stretch card-stretch-half gutter-b'])
	            @include('pages.widgets._widget-4', ['class' => 'card-stretch card-stretch-half gutter-b'])
	        </div>

	        <div class="col-lg-6 col-xxl-4 order-1 order-xxl-1">
	            @include('pages.widgets._widget-5', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-xxl-8 order-2 order-xxl-1">
	            @include('pages.widgets._widget-6', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-lg-6 col-xxl-4 order-1 order-xxl-2">
	            @include('pages.widgets._widget-7', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-lg-6 col-xxl-4 order-1 order-xxl-2">
	            @include('pages.widgets._widget-8', ['class' => 'card-stretch gutter-b'])
	        </div>

	        <div class="col-lg-12 col-xxl-4 order-1 order-xxl-2">
	            @include('pages.widgets._widget-9', ['class' => 'card-stretch gutter-b'])
	        </div>
		</div>
	</div>
</div>
<script src="{{ asset('js/pages/widgets.js') }}" type="text/javascript"></script>
<script type="text/javascript">
	try{
		document.title = "{{ config('app.project_name') }} | Dashboard";
	}catch(e){MainApp.alertErrorBasic(e);}
</script>