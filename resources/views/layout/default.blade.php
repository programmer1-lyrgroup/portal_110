{{--
Template Name: Metronic - Responsive Admin Dashboard Template build with Twitter Bootstrap 4 & Angular 8
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
Renew Support: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
 --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
    <head>
        <meta charset="utf-8"/>

        {{-- Title Section --}}
       <title>{{ config('app.project_name') }} | @yield('title', $page_title ?? '')</title>

        {{-- Meta Data --}}
        <meta name="description" content="@yield('page_description', $page_description ?? '')"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
		<meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Favicon --}}
        <link rel="shortcut icon" href="{{ asset( config('layout.resources.favicon') ) }}" />

        {{-- Fonts --}}
        {{ Metronic::getGoogleFontsInclude() }}
		
        {{-- Page Vendors datatables styles  --}}
        @foreach(config('layout.resources.css_vendor_datatables') as $style)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach
		
        {{-- Global Theme Styles (used by all pages) --}}
        @foreach(config('layout.resources.css') as $style)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach
		
        {{-- Global Theme Styles Main App  --}}
        @foreach(config('layout.resources.css_end_portion') as $style)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach
		
        {{-- Layout Themes (used by all pages) --}}
        @foreach (Metronic::initThemes() as $theme)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css"/>
        @endforeach

        {{-- Includable CSS --}}
        @yield('styles')
    </head>

    <body {{ Metronic::printAttrs('body') }} {{ Metronic::printClasses('body') }}>

        @if (config('layout.page-loader.type') != '')
            @include('layout.partials._page-loader')
        @endif
		<input type="hidden" id="app_token" value="{{ csrf_token() }}" />
		<input type="hidden" id="app_ajax_loading" value="{{ asset('media/extra/ajax-loading.gif') }}" />
		<input type="hidden" id="hidden_page_load" value="" />
        @include('layout.base._layout')
		
		<!--begin::History Panel-->
		<div class="modal modal-sticky modal-sticky-bottom-right" id="kt_history_modal" role="dialog" data-backdrop="false">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<!--begin::Card-->
					<div class="card card-custom">
						<!--begin::Header-->
						<div class="card-header align-items-center px-4 py-1" style="min-height:50px !important">
							<h4 class="modal-title" id="h4_history_header_title">History</h4>
							<button type="button" class="close" data-dismiss="modal"><i class="flaticon2-cancel text-danger"></i></button>
						</div>
						<!--end::Header-->
						<!--begin::Body-->
						<div class="card-body p-2">
							<!--begin: Datatable -->
							<table class="table dataTable row-border" style="width:100%;margin-top:0px !important" id="dt_global_history">
								<thead>
									<tr>
										<th>ACTION</th>
										<th>DATE</th>
										<th>RESPONSIBLE</th>
										<th>REMARKS</th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
							<!--end: Datatable-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::Card-->
				</div>
			</div>
		</div>
		<!--end::History Panel-->
		
        {{-- Global Config (global config for global JS scripts) --}}
        <script>
            var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) !!};
			var BaseURL = "{{url('/')}}/";
        </script>
		
        {{-- Global Theme JS Bundle (used by all pages)  --}}
        @foreach(config('layout.resources.js') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
		
        {{-- Global Theme JS Datatables  --}}
        @foreach(config('layout.resources.js_datatables') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
		
        {{-- Global Theme JS Main App  --}}
        @foreach(config('layout.resources.js_end_portion') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
		
        {{-- Includable JS --}}
        @yield('scripts')
		<script type="text/javascript">
			let local_timeout_key_interval = "{{Auth::user()->sanctum_key_id}}";
			var sessionTimeoutSuccess = function(response){
				// Perform Notification Status
				var messenger_notify = "";
				try{
					messenger_notify = 
						'<div class="btn btn-icon w-auto btn-clean btn-lg p-2 m-0">'+
						'	<a href="{{url("/")}}/{{ config("messenger.messenger_url") }}" target="_blank"><i class="flaticon2-chat text-primary"></i></a>'+
						'</div>';
					if(response.rs.length>0){
						$.each(eval(response.rs), function (obj, val){
							if(val.messenger_msg_count>0){
								messenger_notify = 
									'<div class="btn btn-icon w-auto btn-clean btn-lg p-2 m-0">'+
									'	<a href="{{url("/")}}/{{ config("messenger.messenger_url") }}" class="btn btn-icon pulse pulse-danger" target="_blank"><i class="flaticon2-chat text-primary"></i><span style="left: -10px;margin-right: -3px; position: relative;top: -8px;" class="label label-sm label-rounded label-danger pt-1">'+ val.messenger_msg_count + '</span><span class="pulse-ring"></span></a>' + 
									'</div>';
							}

							return false;
						});
					}
				}catch(e){}

				if(messenger_notify !=""){
					$("#div_topbar_chat_{{$ObjectSuffix}}").html(messenger_notify);
				}
			};
		</script>
        <script type="text/javascript">
			let global_xhr;
			let global_err_msg = [];
			let global_err_msg_cnt = 0;
			
			let popup_windows =	[];
			let popup_windows_cnt=0;
			let HOST_URL = "{{ route('public_index') }}";
			let PORJECT_NAME = "{{ config('app.project_name') }}";
			let DontSendAjaxLockScreen = "False";
			
			let web_registry_value = "{{Auth::user()->sanctum_key_value}}";
			
			toastr.options = {
			  "closeButton": true,
			  "debug": false,
			  "newestOnTop": true,
			  "progressBar": true,
			  "positionClass": "toast-top-full-width",
			  "preventDuplicates": true,
			  "onclick": null,
			  "showDuration": 800, 
			  "hideDuration": 500,
			  "timeOut": (1000 * 100),
			  "extendedTimeOut": (1000 * 10),
			  "showEasing": "swing",
			  "hideEasing": "linear",
			  "showMethod": "fadeIn",
			  "hideMethod": "fadeOut"
			};
		</script>
		
		<script type="text/javascript">
			//URL: https://developer.mozilla.org/en-US/docs/Web/API/WindowEventHandlers/onbeforeunload
			window.addEventListener('beforeunload', function(e){
				// Cancel the event
				e.preventDefault(); // If you prevent default behavior in Mozilla Firefox prompt will always be shown
				// Chrome requires returnValue to be set
				
				try{
					var arr_length = 0;
					try{arr_length = popup_windows.length;} catch(e){}
					
					for (i=0;i<arr_length;i++){
						try{popup_windows[i].close();} catch(e){}
					}
					
					delete e['returnValue'];
				}catch(e){
					alert(e);
				}
			});
			
			history.go(1);
			MainApp.init();
			
			// Hide the StickyToolbar
			$("#app_ul_StickyToolbar").hide();
		</script> 
    </body>
</html>

