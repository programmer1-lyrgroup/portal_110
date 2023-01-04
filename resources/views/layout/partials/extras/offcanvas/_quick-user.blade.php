@php
	$direction = config('layout.extras.user.offcanvas.direction', 'right');
@endphp
 {{-- User Panel --}}
<div id="kt_quick_user" class="offcanvas offcanvas-{{ $direction }} p-5">
	{{-- Header --}}
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-5">
		<h3 class="font-weight-bold m-0">
			User Profile
		</h3>
		<a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="kt_quick_user_close">
			<i class="ki ki-close icon-xs text-muted"></i>
		</a>
	</div>
	
	{{-- Header --}}
	<div class="d-flex align-items-center mt-3">
		<div class="symbol symbol-100 mr-5">
			@if($PHOTO_PATH_base64 == "")
				<div class="symbol-label" id="div_quick_user_photo_path" style="background-image:url('{{ asset('media/users/blank.png') }}')"></div>
			@else
				<div class="symbol-label" id="div_quick_user_photo_path" style="background-image:url( {{$PHOTO_PATH_base64}} )"></div>
			@endif
			<i class="symbol-badge bg-success"></i>
		</div>
		<div class="d-flex flex-column">
			<a href="#" class="font-weight-bold font-size-h5 text-dark-75 text-hover-primary">
				{{ Auth::user()->name }}
			</a>
			<div class="navi mt-2">
				<a href="javascript:void();" class="navi-item" onclick="event.preventDefault();">
					<span class="navi-link p-0 pb-2">
						<span class="navi-icon mr-1">
							{{ Metronic::getSVG("media/svg/icons/Communication/Mail-notification.svg", "svg-icon-lg svg-icon-primary") }}
						</span>
						<span class="navi-text text-muted text-hover-primary text-wrap">{{ Auth::user()->email }}</span>
					</span>
				</a>
				<a href="javascript:void();" class="btn btn-sm btn-light-primary font-weight-bolder py-2 px-5" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Sign Out') }}</a>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
					@csrf
				</form>
			</div>
		</div>
	</div>

	{{-- Separator --}}
	<div class="separator separator-dashed mt-2 mb-3"></div>

	{{-- Nav --}}
	<div class="navi navi-spacer-x-0 p-0">
		{{-- Item --}}
		<a href="javascript:void(0);" 
			class="navi-item"  
			attr-href = "{{url('/')}}/administration/user/myprofile"
			onclick="MainApp.setPage(this);$('.offcanvas-overlay').click();">
			<div class="navi-link">
				<div class="symbol symbol-40 bg-light mr-3">
					<div class="symbol-label">
						<i class="flaticon-profile-1 icon-2x text-info"></i>
					</div>
				</div>
				<div class="navi-text">
					<div class="font-weight-bold">
						My Profile
					</div>
					<div class="text-muted">
						Account settings and more...
					</div>
				</div>
			</div>
		</a>
	</div>

	{{-- Separator --}}
	<div class="separator separator-dashed mt-2 mb-3"></div>
	{{-- Log-in history --}}
	<h5 class="mb-5">Log-in history ( In / Out / Failed )</h5>
	 
	{{-- Content --}}
    <div class="offcanvas-content pr-5" style="max-height: 70%;">
		{{-- Item --}}
		@if($rsLogHistory != null)
			@foreach($rsLogHistory as $row)
				<div class="d-flex align-items-center @if($row->LOGTYPE == "IN") bg-light-success @elseif($row->LOGTYPE == "OUT") bg-light-info @else bg-gray-100  @endif rounded p-2 mb-2">
					@if($row->LOGTYPE == "IN") 	
						<span class="svg-icon svg-icon-success mr-5">
							<i class="fas fa-user-check text-success mr-5"></i>
						</span>
					@elseif($row->LOGTYPE == "OUT") 
						<span class="svg-icon svg-icon-info mr-5">
							<i class="fas fa-lock text-info mr-5"></i>
						</span>
					@else 
						<span class="svg-icon svg-icon-danger mr-5">
							<i class="fas fa-user-secret text-danger mr-5"></i>
						</span>
					@endif
					<div class="d-flex flex-column flex-grow-1 mr-2">
						<a href="javascript:void(0);" class="font-weight-normal @if($row->LOGTYPE == "IN" || $row->LOGTYPE == "OUT") text-dark  @else text-danger  @endif  text-hover-primary font-size-lg mb-1">Host: {{$row->HOSTNAME}}</a>
						<span class="text-muted font-size-sm">Date: {{$row->DATELOG}}</span>
					</div>
					<span class="font-weight-bolder  @if($row->LOGTYPE == "IN") text-success @elseif($row->LOGTYPE == "OUT") text-info @else text-danger  @endif  py-1 font-size-lg">{{$row->LOGTYPE}}</span>
				</div>
			@endforeach
		@else
			<div class="d-flex align-items-center bg-light-warning rounded p-5 gutter-b">
				<span class="svg-icon svg-icon-warning mr-5">
					{{ Metronic::getSVG("media/svg/icons/Home/Library.svg", "svg-icon-lg") }}
				</span>
				<div class="d-flex flex-column flex-grow-1 mr-2">
					<a href="#" class="font-weight-normal text-dark-75 text-hover-primary font-size-lg mb-1">Coming</a>
					<span class="text-muted font-size-sm">Soon...</span>
				</div>
			</div>
		@endif
    </div>
	{{-- Separator --}}
	<div class="separator separator-dashed mt-7 mb-7"></div>
</div>
