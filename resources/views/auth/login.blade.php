<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head>
		<meta charset="utf-8" />
		<title>Welcome to {{ config('app.project_name') }}</title>
		<meta name="description" content="Login page example" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
		<meta name="csrf-token" content="{{ csrf_token() }}">
		
		<!--begin::Fonts-->
		<link rel="stylesheet" href="custom/css/fonts/Poppins.css">
		
		<!--end::Fonts-->
		<!--begin::Page Custom Styles(used by this page)-->
		<link href="{{ asset('css/pages/login/login-2.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<!--end::Page Custom Styles-->
		
		<!--begin::Global Theme Styles(used by all pages)-->
		<link href="{{ asset('plugins/global/plugins.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('plugins/custom/prismjs/prismjs.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('css/style.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		
		<!--end::Global Theme Styles-->
		<!--begin::Layout Themes(used by all pages)-->
		<link href="{{ asset('css/themes/layout/header/base/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('css/themes/layout/header/menu/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('css/themes/layout/brand/dark.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('css/themes/layout/aside/dark.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
		<!--end::Layout Themes-->
		
		<link rel="shortcut icon" href="{{ asset( config('layout.resources.favicon') ) }}" />
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Login-->
			<div class="login login-2 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white">
				<!--begin::Aside-->
				<div class="login-aside order-1 order-lg-1 d-flex flex-row-auto position-relative overflow-hidden">
					<!--begin: Aside Container-->
					<div class="d-flex flex-column-fluid flex-column justify-content-between py-9 px-7 py-lg-13 px-lg-35">
						<!--begin::Logo-->
						<div class="d-flex flex-column-auto flex-column pt-lg-3 pt-3"> <!-- class="d-flex flex-column-auto flex-column pt-lg-40 pt-15" -->
							<!--begin::Aside header-->
							<a href="{{ route('login') }}" class="text-center mb-1">
								<img src="{{ asset('media/logos/LYRLogo.png') }}" class="max-h-120px" alt="" />
							</a>
							<!--end::Aside header-->
							<!--begin::Aside title-->
							<h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #2c5682;">Welcome to
							<br />{{ config('app.project_name') }}</h3>
							<!--end::Aside title-->
						</div>
						<!--end::Logo-->
						<!--begin::Aside body-->
						<div class="d-flex flex-column-fluid flex-column flex-center">
							<!--begin::Signin-->
							<div class="login-form login-signin py-3"> <!-- class="login-form login-signin py-11" -->
								<!--begin::Form-->
								<form class="form" novalidate="novalidate" method="POST" action="{{ route('login') }}">
									@csrf
									<!--begin::Title-->
									<div class="text-center pb-8">
										<h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Your journey begins here.</h3>
									</div>
									<!--end::Title-->
									<!--begin::ErrorMessage-->
									@error('username')
										<div class="text-center pb-8 alert alert-danger alert-dismissible">
										  <button type="button" class="close" data-dismiss="alert">&times;</button>
										  <strong>{{ $message }}</strong>
										</div>
									@enderror
									<!--end::ErrorMessage-->
									
									<!--begin::Form group-->
									<div class="form-group">
										<label class="font-size-h6 font-weight-bolder text-dark">{{ __('User Name') }}</label>
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">
													<i class="flaticon2-user icon-lg"></i>
												</span>
											</div>
											<input class="form-control @error('username')is-invalid @enderror h-auto py-7 px-6" type="text" maxlength="30" name="username" id="username" value="{{ old('username') }}" required autocomplete="username" autofocus />
										</div>
									</div>
									
									<!--end::Form group-->
									<!--begin::Form group-->
									<div class="form-group">
										<label class="font-size-h6 font-weight-bolder text-dark pt-5">{{ __('Password') }}</label>
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">
													<i class="flaticon-lock icon-lg"></i>
												</span>
											</div>
											<input class="form-control h-auto py-7 px-6" type="password" maxlength="60" name="password" autocomplete="off" />
										</div>
									</div>
									<!--end::Form group-->
									<!--begin::Action-->
									<div class="text-right pt-2">
										<button type="submit"  class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">Sign In</button>
									</div>
									<!--end::Action-->
								</form>
								<!--end::Form-->
							</div>
							<!--end::Signin-->
						</div>
						<!--end::Aside body-->
					</div>
					<!--end: Aside Container-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="content order-2 order-lg-2 d-flex flex-column w-100 pb-0" style="background-image: url('{{ asset("media/bg/lyr/1.jpg") }}');background-size:cover; background-repeat:   no-repeat; background-position: center center; " id="div_backstretch" >
					<!--begin::Image--> 
					<div class="content-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url({{ asset('media/svg/illustrations/login-visual-2.svg') }});"></div>
					<!--end::Image-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
		<script>var HOST_URL = "{{ route('login') }}";</script>
		<!--begin::Global Config(global config for global JS scripts)-->
		<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
		<!--end::Global Config-->
		<!--begin::Global Theme Bundle(used by all pages)-->
        {{-- Global Theme JS Bundle (used by all pages)  --}}
        @foreach(config('layout.resources.js') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
		
		<script src="{{ asset('plugins/custom/backstretch/backstretch.bundle.js') }}" type="text/javascript"></script>
		<!--end::Global Theme Bundle-->
	</body>
	<!--end::Body-->
</html>
<!--
<script type="text/javascript">
	jQuery(document).ready(function(){
		 $("#div_backstretch").backstretch([
		@foreach(config('layout.resources.lyr_bg') as $bg )
			"{{ asset($bg) }}",
		@endforeach
		],{
			duration: (1000 * 50) // 50 Seconds
			,fade: (1000 * 10)  // 10 Seconds
		});
	});
</script>
-->