"use strict";
var MainApp = function(){
	let xhr;
	let $toastlast;
	let dt_global_history;
	let url_cache = [];
	let handleSidebarMenu = function(){
		function get_ajax_error_page(xhrStatus){
			let retHtml = '';
			retHtml = 
				'<div class="subheader py-2 subheader-solid" id="kt_subheader">' + 
				'    <div class="container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">' + 
				'        <div class="d-flex align-items-center flex-wrap mr-1">' + 
				'           <h5 class="text-dark font-weight-bold my-2 mr-5">' + 
				'                <mark>Page</mark> not Found! ' + 
				'            </h5> ' + 
				'        </div> ' + 
				'    </div> ' + 
				'</div> ' + 
				'<div class="container-fluid">' + 
				'	<div class="d-flex"> ' + 
				'			<div class="d-flex flex-column flex-root">' + 
				'				<div class="error error-3 d-flex flex-row-fluid bgi-size-cover bgi-position-center" style="min-height: 78%;position:fixed;width: 84%;background-image: url('+ BaseURL + '/media/error/bg3.jpg);">' + 
				'					<div class="px-10 px-md-30 py-10 py-md-0 d-flex flex-column justify-content-md-center">' + 
				'						<h1 class="error-title text-stroke text-transparent">404</h1>' + 
				'						<p class="display-4 font-weight-boldest text-white mb-12">How did you get here</p>' + 
				'						<p class="font-size-h1 font-weight-boldest text-dark-75 pt-20">Sorry we can\'t seem to find the page you\'re looking for.</p>' + 
				'						<p class="font-size-h4 line-height-md" style="background-color: #fed3a4;">There may be a misspelling in the URL entered,or the page you are looking for may no longer exist.</p>' + 
				'					</div>' + 		 
				'				</div>' + 	 
				'			</div>' + 	
				'	</div>' + 
				'</div>' + 
				
				'<link href="' + HOST_URL + '/css/pages/error/error-3.css?v=7.0.5 " rel="stylesheet" type="text/css" />'
				;
				
				try{
					document.title = PORJECT_NAME + " | Page not Found!";
				}catch(e){
					MainApp.alertErrorBasic(e);
				}
	
			return retHtml;
		} // (End Of) => get_ajax_error_page(xhrStatus)
		
		function submit_ajax(pHref){
			try{
				let response_found_in_json = false;
				let response_object;

				KTUtil.scrollTop();
				if (xhr && xhr.readystate != 4){xhr.abort();}
				MainApp.blockUI();

				$.each(url_cache,function(obj, val){
					if(val.url == pHref){
						response_found_in_json = true;
						response_object = val.res
					}
				}); // (End Of) => $.each(url_cache,function(obj, val)

				if(response_found_in_json == true){
					console.log(`From Cache:handleSidebarMenu=>url(${pHref})`);

					MainApp.unblockUI();
					localStorage.clear();
					let kt_content = $("#kt_content");
					kt_content.empty();
					kt_content.html(response_object);
				}else if(response_found_in_json == false){
					xhr = jQuery.ajax({
						type: "POST"
						,url: pHref
						,data:{_token: $("#app_token").val(),init_page:"true" }
						,success:function(response){
							// URL Caching is not applicable
							// url_cache.push({url: pHref,res:response});

							MainApp.unblockUI();
							localStorage.clear();
							let kt_content = $("#kt_content");
							kt_content.empty();
							kt_content.html(response);
						}
						,error: function(xhr, exception,errorThrown){
							MainApp.unblockUI();
							let msg = '';
							if (xhr.status === 0) {
								msg = 'Not connected.\n Verify your Network.';
							} else if (xhr.status == 404) {
								msg = get_ajax_error_page(xhr.status);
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
							let kt_content = $("#kt_content");
							kt_content.empty();
							kt_content.html(msg);
						}
					}); // (End Of) => xhr = jQuery.ajax(
				} // (End Of) => else if(response_found_in_json == false)

			}catch(e){
				MainApp.alertErrorBasic(e);
			}
		} // (End Of) => function submit_ajax(pHref)
		
        // handle ajax links
        jQuery('#kt_aside_menu').on('click', 'li > a.menu-link', function(e){
            e.preventDefault();
			try{
				clear_object();
				MainApp.hide_global_object();
				
				// Remove Css Class menu-item-active
				try{
					jQuery.each( jQuery('#kt_aside_menu').find("li"),function(i,val){ jQuery(val).removeClass("menu-item-active") });
				}catch(e){}
				
				// Add Css Class menu-item-active
				try{
					let parent_li = jQuery(this).parents('li')[0];
					jQuery(parent_li).addClass("menu-item-active");
				}catch(e){}
				
				let attr_href = $(this).attr('attr-href');
				if(attr_href !="#"){
					try{MainApp.hide_toastr_error();}catch(e){alert(e);}
					
		            submit_ajax(attr_href);
				}
			}catch(e){
				MainApp.alertErrorBasic(e);
			}
        }); // (End Of) => jQuery('#kt_aside_menu').on('click', 'li > a.menu-link', function(e)
		
		function clear_object(){
			jQuery(".daterangepicker").remove();
			
		}
		
		// Call JS Function to Get Dashboard Content
		submit_ajax(HOST_URL + '/dashboard');
    } // (End Of) => var handleSidebarMenu = function()
	
	var handleSessionTimeout = function(){
		const _warnAfter = ((1000 * 60) * 240); // 1 Second = 1000; [ ((1000 * 60) * 240) => 240 Minutes ]
		const _redirAfter =  ((1000 * 60) * 480); // 1 Second = 1000; [ ((1000 * 60) * 480) => 480 Minutes ]	
		const _keepAliveInterval =  1000 * 45; // 1 Second = 1000; [ 45 Seconds ] 
		
		/*
		$.sessionTimeout({
			keepAliveUrl: 'keep-alive',
			ajaxData:null,
			warnAfter: _warnAfter,
			redirAfter: _redirAfter,
			keepAliveInterval: _keepAliveInterval,
			countdownBar: true,
			onWarn: function (){
				// Do no thing ...
			},
			onRedir: function () {
				DontSendAjaxLockScreen = "False";
				Lock_Screen();
			},
			onSuccess:function(response){
				// Perform Notification Status
				console.log(response);
			}
		});
		*/
		$.sessionTimeout({
			keepAliveUrl: 'keep-alive',
			ajaxData:null,
			warnAfter: _warnAfter,
			redirAfter: _redirAfter,
			keepAliveInterval: _keepAliveInterval,
			countdownBar: true,
			onWarn: function (){
				// Do no thing ...
			},
			onRedir: function () {
				DontSendAjaxLockScreen = "False";
				Lock_Screen();
			},
			onSuccess: sessionTimeoutSuccess
		});
	} // (End Of) => var handleSessionTimeout = function()
	
	return{
		init:function(){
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
			
			handleSidebarMenu(); // handles main menu
			
			handleSessionTimeout(); // handles SessionTimeout
			
			MainApp.handle_APP_StickyToolbarButtons();
		} // (End Of) => init:function()
		
		,open_my_profile:function(){
			alert(jQuery("#app_token").val());
		}
		
		,hide_APP_StickyToolbar:function(){
			jQuery("#app_ul_StickyToolbar").hide();
		}
		
		,hide_global_object:function(){
			jQuery("#kt_history_modal").modal('hide');
			jQuery("#app_ul_StickyToolbar").hide();
		} // (End Of) => hide_global_object:function()
		
		,handle_APP_StickyToolbarButtons:function(){
			 dt_global_history = $("#dt_global_history").DataTable({
				responsive: true
				,Destroy:true
				,"paging":   true
				,"searching": true
				,"info":     true
				,"ordering": false
				,"lengthMenu": [[10,20,40, -1], [10,20,40,"All"]]
				,"order": []
				,columns:[
					{ data: "action", title: "<b>ACTION</b>"}
					,{ data: "date", title: "<b>DATE</b>"}
					,{ data: "responsible", title: "<b>RESPONSIBLE</b>"}
					,{ data: "remarks", title: "<b>REMARKS</b>"}
				]
				,columnDefs:[
					{ targets: [0],width: 15,'max-width': '15px',"orderable": false }
					,{ targets: [1],width: 90,"orderable": false }
					,{ targets: [2],width: 150,"orderable": false }
					,{ targets: [3],width: 500,"orderable": false }
				]
			 }); // (End Of) => dt_global_history.DataTable
			 dt_global_history.columns.adjust().draw();
			
			let list_wrapper = $("#dt_global_history_wrapper");
			let div_row = $(list_wrapper).children();
			try{$(div_row[0]).attr("style", "margin-left:0px");}catch(e){}
			try{$(div_row[1]).attr("style", "margin-left:0px;width:100%;overflow:auto;max-height:450px;");}catch(e){}
			
			jQuery("#aHref_history").click(function(e){
				let record_name = jQuery(this).attr("record_name");
				let record_key = jQuery(this).attr("record_key");
				
				
				jQuery("#h4_history_header_title").html('<i class="fas fa-history text-info"></i> History[ ' + record_name + ' ]');
			}); // (End Of) =. $("#aHref_history").click(function(e)
		} // (End Of) => handle_APP_StickyToolbarButtons:function()
		
		,show_APP_StickyToolbar:function(pRecordName = "", pRecordKey = "",rsStatHis = null){
			try{jQuery("#aHref_history").removeAttr("record_name");}catch(e){}
			try{jQuery("#aHref_history").removeAttr("record_key");}catch(e){}
 
			jQuery("#aHref_history").attr("record_name", pRecordName);
			jQuery("#aHref_history").attr("record_key", pRecordKey);
			
			
			dt_global_history
				.search( '' )
				.columns().search( '' )
				.clear()
				.draw();
			if(rsStatHis){dt_global_history.rows.add(rsStatHis).draw( true );}
			
			
			jQuery("#app_ul_StickyToolbar").show();
		} // (End Of) => show_APP_StickyToolbar:function(pRecordName, pRecordKey)
		
		,show_toastr_error:function(pTitle, pMessage){
			$toastlast = toastr["error"]("", "");
			try{toastr.clear($toastlast);}catch(e){}
			try{toastr.clear();}catch(e){}
			
			setTimeout(
				function(){
					$toastlast = toastr["error"](pMessage, pTitle); // Wire up an event handler to a button in the toast, if it exists
				}
			,200);
		} // (End Of) => show_toastr_error:function(pTitle, pMessage)
		
		,show_toastr_info:function(pTitle, pMessage){
			$toastlast = toastr["info"]("", "");
			try{toastr.clear($toastlast);}catch(e){console.log(e);}
			try{toastr.clear();}catch(e){console.log(e);}
			
			setTimeout(
				function(){
					$toastlast = toastr["info"](pMessage, pTitle); // Wire up an event handler to a button in the toast, if it exists
				}
			,200);
		} // (End Of) => show_toastr_info:function(pTitle, pMessage)
		
		,hide_toastr_error:function(){
			try{toastr.clear($toastlast);}catch(e){console.log(e);}
			try{toastr.clear();}catch(e){console.log(e);}
		} // (End Of) => hide_toastr_error:function()
		
		,alertErrorBasic:function(errMsg,TypeOfObject,FocusObject){
			swal.fire({
				text: errMsg,
				icon: "error",
				buttonsStyling: false,
				confirmButtonText: "Ok!",
				customClass:{
					confirmButton: "btn font-weight-bold btn-light-primary"
				}
			}).then(function(){
				KTUtil.scrollTop();
				if(TypeOfObject == "input_text"){
					setTimeout(function(){FocusObject.focus();}, 500); 
				}else if(TypeOfObject == "select"){
					setTimeout(function(){FocusObject.focus();}, 500); 
				}
			});
		} // (End Of) => alertErrorBasic:function(errMsg)
		
		,alertInfoBasic:function(pMsg){
			swal.fire({
				text: pMsg,
				icon: "info",
				buttonsStyling: false,
				confirmButtonText: "Ok!",
				customClass:{
					confirmButton: "btn font-weight-bold btn-light-primary"
				}
			}).then(function(){
				KTUtil.scrollTop();
			});
		} // (End Of) => alertInfoBasic:function(pMsg)
		
		,unblockUI:function(){
			setTimeout(jQuery.unblockUI, 100); 
		}
		
		,blockUI:function(){
			var app_ajax_loading = $("#app_ajax_loading").val();
			var message = '<h1>Please wait...</h1>';
			try{
				app_ajax_loading = app_ajax_loading.trim();
				if(app_ajax_loading !=""){
					message = '<h1>Please wait... <img src="' + app_ajax_loading + '" /></h1>';
				}
			}catch(e){}
			
			jQuery.blockUI({
				message: message
				,css:{
					border: 'none', 
					padding: '15px', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: 0.7, 
					color: '#fff' 
				}
			}); 
		} // (End Of) => blockUI:function()
		
		,unblockUI_Object:function(ObjRef){
			setTimeout(
				function(){ 
					try{ObjRef.unblock();}catch(e){console.log(e);}
				}
			, 100); 
		}
		
		,blockUI_Object:function(ObjRef){
			let app_ajax_loading = $("#app_ajax_loading").val();
			let message = '<h1>Please wait...</h1>';
			try{
				app_ajax_loading = app_ajax_loading.trim();
				if(app_ajax_loading !=""){
					message = '<h1>Please wait... <img src="' + app_ajax_loading + '" /></h1>';
				}
			}catch(e){}
			ObjRef.block({
				message: message
				,css:{
					border: 'none', 
					padding: '15px', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: 0.7, 
					color: '#fff' 
				}
			}); 
		} // (End Of) => block:function()
		
		,open_window_from_error:function(pGlobal_Err_Msg_Cnt_Index){
			let html = global_err_msg[pGlobal_Err_Msg_Cnt_Index];
			let wnd = window.open("about:blank", "", "_blank");
			wnd.document.write(html);
		} // (End Of) => open_window_from_error:function(pGlobal_Err_Msg_Cnt_Index)
		
		,setPage:function(obj){
			KTUtil.scrollTop();
			let href_back = $(obj).attr("attr-href_back");
			let url = $(obj).attr("attr-href");
			let token2 = $(obj).attr("attr-token2");
			let token200 = $(obj).attr("attr-token200");
			let token201 = $(obj).attr("attr-token201");
			let token202 = $(obj).attr("attr-token202");
			let token203 = $(obj).attr("attr-token203");
			let token204 = $(obj).attr("attr-token204");
			
			let dashboard = $(obj).attr("attr-dashboard");
			let app = $(obj).attr("attr-app");
			let subapp = $(obj).attr("attr-subapp");
			
			let token=$("#app_token").val();
			let kt_content = $("#kt_content");

			try{delete jQuery.ajaxSettings.headers["token"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token2"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token3"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token200"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token202"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token203"];}catch(e){}
			try{delete jQuery.ajaxSettings.headers["token204"];}catch(e){}
			
			MainApp.hide_global_object();
			MainApp.hide_toastr_error();
			
			// ************************************************************************************************
			// Call the function to remove unclosed instance to prevent memory leak
			// ************************************************************************************************
			try{ AppUtility.remove_unclosed_dialog_instance(); }catch(e){}
			// ************************************************************************************************
			// (End of) => Call the function to remove unclosed instance to prevent memory leak
			// ************************************************************************************************
			MainApp.blockUI();
			if (xhr && xhr.readystate != 4){ xhr.abort(); }

			let response_found_in_json = false;
			let response_object;
			$.each(url_cache,function(obj, val){
				if(val.url == url){
					response_found_in_json = true;
					response_object = val.res
				}
			}); // (End Of) => $.each(url_cache,function(obj, val)
			
			if(response_found_in_json == true){
				console.log(`From Cache:setPage=>url(${url})`);
				MainApp.unblockUI();
				localStorage.clear();
				kt_content.empty();
				kt_content.html(response_object);
			}else{
				let data_config = {
					_token: token,
					token2: token2,
					token200:token200,
					token201:token201,
					token202:token202,
					token203:token203,
					token204:token204,
					dashboard:dashboard,
					app:app,
					subapp:subapp,
					init_page: "true"
				};

				xhr = jQuery.ajax({
					type: "post",
					cache: false,
					data:data_config,
					url: url,
					dataType: "html",
					success:function(res){
						// URL Caching is not applicable
						// url_cache.push({url: pHref,res:response});

						MainApp.unblockUI();
						localStorage.clear();
						kt_content.empty();
						kt_content.html(res);
					},
					error: function(xhr, ajaxOptions, thrownError){
						let hold_global_err_msg_cnt = global_err_msg_cnt;
						global_err_msg[hold_global_err_msg_cnt] = xhr.responseText;
						global_err_msg_cnt = global_err_msg_cnt + 1;
						
						let html = "<div class=\"subheader py-2 {{ Metronic::printClasses('subheader', false) }}\">	" + 							
								"	<div class=\"container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap\"> " + 	
									"		<div class=\"d-flex align-items-center\">  " + 	
									"			<label class=\"text-dark h5\"><i class=\"flaticon2-open-text-book icon-lg\"></i> <mark>Internal Server Error!</mark></label>  " + 	
									"		</div>  " + 	
									"		<div class=\"d-flex align-items-center flex-wrap mr-2\">  " + 	
									"			<button type=\"button\" class=\"btn btn-sm btn-danger mr-2\"  " + 	
									"					onclick=\"javascript:MainApp.setPage(this);\"   " + 	
									"					attr-href=\"" + href_back + "\">  " + 	
									"				<i class=\"flaticon2-back-1 icon-lg\"></i> Back" + 	
									"			</button>  " + 	
									"		</div>  " + 	
									"	</div>	  " + 			
									"</div>";
						html = html + 
							"<div class=\"container-fluid\">" + 
							"	<div class=\"d-flex\">" + 
							"		<div class=\"d-flex flex-column flex-root\">" + 
							"			<h4>Could not load the requested content. <a href=\"javascript:MainApp.open_window_from_error(" + hold_global_err_msg_cnt + ");\">View Error</a> </h4><br />" +  
							"		</div>" + 
							"	</div>" + 
							"</div>";		
						localStorage.clear();
						kt_content.empty();
						kt_content.html(html);
						MainApp.unblockUI();
					}
				}); // (End Of) =. xhr = jQuery.ajax({
			}
		
		}// (End Of) => var setPage = function(obj)
		
	}; // (End of) => return 
	
}(); // (End of) => var MainApp = function()
