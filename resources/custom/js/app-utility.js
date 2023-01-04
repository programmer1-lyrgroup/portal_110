var AppUtility = function(){
	var unclosed_dialog = [];
	return{
		// Remove the formatting to get integer data for summation
		intVal:function (i) {
			return typeof i === 'string' ?
				i.replace(/[\$,]/g, '')*1 :
				typeof i === 'number' ?
					i : 0;
		}
		
		,LoadingOverlayHideObject:function(pObject){
			// Here we might call the "hide" action 2 times, or simply set the "force" parameter to true:
			$(pObject).LoadingOverlay("hide", true);	
		}
		
		,LoadingOverlayTextDisplay:function(pObject,pMessage){
			jQuery(pObject).LoadingOverlay(
				"show"
				,{
				    image: ""
					,"font-size"  : "15px"
					,background  : "rgba(192,192,192, 0.8)"
				    ,text: pMessage
				}
			); 
		} // (End Of) => LoadingOverlayTextDisplay:function(pObject,pMessage)
		
		,block_html_object_helper:function(objID){
			App.blockUI($(objID),true);
			var blockElement = $(objID).find(".blockElement");
			blockElement.remove();
		} // (End of) => block_html_object_helper:function()
			
		,string_to_date:function(strDate){
			var retVal;
			try{
				var parts =strDate.split('/');  //'04/03/2014'.split('/');
				//please put attention to the month (parts[0]), Javascript counts months from 0:
				// January - 0, February - 1, etc
				retVal =  new Date(parts[2],parts[0]-1,parts[1]);
			}catch(e){retVal = new Date();}
			return retVal.getTime();
		} // End of string_to_date:function(strDate)
		
		,numberWithCommas:function(nNumber,nDecimals){
			try{
				// Replace all commas with regular expression
				var tmp = nNumber.replace(/,/g, '');
				nNumber = tmp;
			}catch(e){}
			try{
				nNumber= parseFloat(nNumber); // Parse to numeric
			}catch(e){}
			try{
				nNumber = nNumber.toFixed(nDecimals); // Set the decimal point
			}catch(e){}
		    var parts = nNumber.toString().split(".");
		    return parts[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, ",") + (parts[1] ? "." + parts[1] : "");
		} // End of numberWithCommas:function(nNumber,nDecimals)
		
 		,uuidv4:function(){
			return 'xxxxxxxxxxxx4xxxyxxxxxxxxxxxxxxx'.replace(/[xy]/g, function(c){
				var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
				return v.toString(16);
			});
		}
		
		,push_dialog_instance_key:function(dialog_instance_id){
			var  DTDataDtls = { "ID": dialog_instance_id };
			unclosed_dialog.push(DTDataDtls);
		}// End of push_dialog_instance_key:function(dialog_instance_id)
		
		,clearRegiterTimerObject:function(){
			// Clear Timer ID
			try{clearInterval(rvf_account_timer);}catch(e){}
			
		} // (End of) => clearRegiterTimerObject:function()
		
		,remove_unclosed_dialog_instance:function(){
			$.each(unclosed_dialog,function(obj, val){
				try{
					$("#" + val.ID).dialog('destroy').remove();
				}catch(e){
					//console.log(e);
				}
			}); // End of $.each(unclosed_dialog,function(obj, val)
			unclosed_dialog = [];
			
			
			try{ $("#ui-datepicker-div").remove(); }catch(e){}
			try{ $(".ui-datepicker").remove(); }catch(e){}
			try{ $(".daterangepicker").remove(); }catch(e){}
			try{ $(".select2-drop-mask").remove(); }catch(e){}
			try{ $(".select2-drop").remove(); }catch(e){}
		} // End of remove_unclosed_dialog_instance:function()
		
		,removeCommas:function(pArg0){
			var nNumber = 0;
			try{
				// Replace all commas with regular expression
				var tmp = pArg0.replace(/,/g, '');
				nNumber = tmp;
			}catch(e){nNumber = 0;}
			return (nNumber*1); // Convert to Numeric ( * 1)
		} // End of removeCommas:function(pArg0)
		
		,getFormatedJSONString:function(SERIAL_JSON){
			try{
				SERIAL_JSON	= SERIAL_JSON.trim().toUpperCase();
			}catch(e){}
			try{
				if(SERIAL_JSON.charAt(0)=='"'){
					SERIAL_JSON = SERIAL_JSON.substr(1); // Remove the first character
				}
			}catch(e){}
			try{
				if(SERIAL_JSON.charAt(SERIAL_JSON.length-1)=='"'){
					SERIAL_JSON = SERIAL_JSON.slice(0, -1); // Remove the last character
				}
			}catch(e){}
			return SERIAL_JSON;
		} // (End of)=> getFormatedJSONString:function(SERIAL_JSON)
		
		,open_window:function(pdf_file,pPrefixTarget,pCSRF_token,gql_app=0,module,rec_type, ref_id){
			var window_target = pPrefixTarget + popup_windows_cnt;
			var window_height = $(window).height();
			var window_width =  $(window).width();
			if(window_width<950){
				window_width = window_width;
			}else{
				window_width = 950;
			}
			
			var form = document.createElement("form");
			form.setAttribute("method", "post");
			form.setAttribute("action", "reports/public documents/pdf");
			form.setAttribute("target", window_target);
			
			var hiddenField_module = document.createElement("input"); 
			hiddenField_module.setAttribute("type", "hidden");
			hiddenField_module.setAttribute("name", "module");
			hiddenField_module.setAttribute("value", module);
			form.appendChild(hiddenField_module);
			
			var hiddenField_rec_type = document.createElement("input"); 
			hiddenField_rec_type.setAttribute("type", "hidden");
			hiddenField_rec_type.setAttribute("name", "rec_type");
			hiddenField_rec_type.setAttribute("value", rec_type);
			form.appendChild(hiddenField_rec_type);

			var hiddenField_ref_id = document.createElement("input"); 
			hiddenField_ref_id.setAttribute("type", "hidden");
			hiddenField_ref_id.setAttribute("name", "ref_id");
			hiddenField_ref_id.setAttribute("value", ref_id);
			form.appendChild(hiddenField_ref_id);

			var hiddenField_token = document.createElement("input"); 
			hiddenField_token.setAttribute("type", "hidden");
			hiddenField_token.setAttribute("name", "_token");
			hiddenField_token.setAttribute("value", pCSRF_token);
			form.appendChild(hiddenField_token);
			
			var hiddenField_title = document.createElement("input"); 
			hiddenField_title.setAttribute("type", "hidden");
			hiddenField_title.setAttribute("name", "title");
			hiddenField_title.setAttribute("value", "PDF Viewer");
			form.appendChild(hiddenField_title);
			
			var hiddenField_gql_app = document.createElement("input"); 
			hiddenField_gql_app.setAttribute("type", "hidden");
			hiddenField_gql_app.setAttribute("name", "gql_app");
			hiddenField_gql_app.setAttribute("value", gql_app);
			form.appendChild(hiddenField_gql_app);

			var hiddenField_pdffile = document.createElement("input"); 
			hiddenField_pdffile.setAttribute("type", "hidden");
			hiddenField_pdffile.setAttribute("name", "pdffile");
			hiddenField_pdffile.setAttribute("value", pdf_file);
			form.appendChild(hiddenField_pdffile);
			
			document.body.appendChild(form);
			popup_windows[popup_windows_cnt] = window.open('', window_target,'location=no,height='+  window_height +',width='+ window_width +',scrollbars=no,status=no');
			form.submit();
			try{form.remove();}catch(e){}
			popup_windows_cnt++;
		} // End of open_window:function(pdf_file,pPrefixTarget)
		
		,open_window_images:function(image_file,pPrefixTarget,pCSRF_token,gql_app=0,module,rec_type, ref_id){
			var window_target = pPrefixTarget + "_" + popup_windows_cnt;
			var window_height = $(window).height();
			var window_width =  $(window).width();
			
			if(window_height<800){
				window_height = window_height;
			}else{
				window_height = 800;
			}
			
			if(window_width<700){
				window_width = window_width;
			}else{
				window_width = 700;
			}
			
			var form = document.createElement("form");
			form.setAttribute("method", "post");
			form.setAttribute("action", "reports/public documents/images");
			form.setAttribute("target", window_target);
			
			var hiddenField_module = document.createElement("input"); 
			hiddenField_module.setAttribute("type", "hidden");
			hiddenField_module.setAttribute("name", "module");
			hiddenField_module.setAttribute("value", module);
			form.appendChild(hiddenField_module);

			var hiddenField_rec_type = document.createElement("input"); 
			hiddenField_rec_type.setAttribute("type", "hidden");
			hiddenField_rec_type.setAttribute("name", "rec_type");
			hiddenField_rec_type.setAttribute("value", rec_type);
			form.appendChild(hiddenField_rec_type);

			var hiddenField_ref_id = document.createElement("input"); 
			hiddenField_ref_id.setAttribute("type", "hidden");
			hiddenField_ref_id.setAttribute("name", "ref_id");
			hiddenField_ref_id.setAttribute("value", ref_id);
			form.appendChild(hiddenField_ref_id);

			var hiddenField_token = document.createElement("input"); 
			hiddenField_token.setAttribute("type", "hidden");
			hiddenField_token.setAttribute("name", "_token");
			hiddenField_token.setAttribute("value", pCSRF_token);
			form.appendChild(hiddenField_token);
			
			var hiddenField_title = document.createElement("input"); 
			hiddenField_title.setAttribute("type", "hidden");
			hiddenField_title.setAttribute("name", "title");
			hiddenField_title.setAttribute("value", "Image Viewer");
			form.appendChild(hiddenField_title);
			
			var hiddenField_gql_app = document.createElement("input"); 
			hiddenField_gql_app.setAttribute("type", "hidden");
			hiddenField_gql_app.setAttribute("name", "gql_app");
			hiddenField_gql_app.setAttribute("value", gql_app);
			form.appendChild(hiddenField_gql_app);
			
			var hiddenField_image_file = document.createElement("input"); 
			hiddenField_image_file.setAttribute("type", "hidden");
			hiddenField_image_file.setAttribute("name", "image_file");
			hiddenField_image_file.setAttribute("value", image_file);
			form.appendChild(hiddenField_image_file);
			
			document.body.appendChild(form);
			popup_windows[popup_windows_cnt] = window.open('', window_target,'location=no,height='+ window_height +',width='+ window_width +',scrollbars=no,status=no');
			form.submit();
			try{form.remove();}catch(e){}
			popup_windows_cnt++;
		}// ( End of ) => open_window_images_billing:function(image_file)
 
 		,open_window_images_dl:function(image_file,pPrefixTarget,pCSRF_token){
			var window_target = pPrefixTarget + "_" + popup_windows_cnt;
			var window_height = $(window).height();
			var window_width =  $(window).width();
			if(window_height<800){
				window_height = window_height;
			}else{
				window_height = 800;
			}
			
			if(window_width<700){
				window_width = window_width;
			}else{
				window_width = 700;
			}
			
			var form = document.createElement("form");
			form.setAttribute("method", "post");
			form.setAttribute("action", "reports/public documents/images/dl");
			form.setAttribute("target", window_target);
			
			var hiddenField_token = document.createElement("input"); 
			hiddenField_token.setAttribute("type", "hidden");
			hiddenField_token.setAttribute("name", "_token");
			hiddenField_token.setAttribute("value", pCSRF_token);
			form.appendChild(hiddenField_token);
			
			var hiddenField_title = document.createElement("input"); 
			hiddenField_title.setAttribute("type", "hidden");
			hiddenField_title.setAttribute("name", "title");
			hiddenField_title.setAttribute("value", "Image Viewer");
			form.appendChild(hiddenField_title);
			
			var hiddenField_image_file = document.createElement("input"); 
			hiddenField_image_file.setAttribute("type", "hidden");
			hiddenField_image_file.setAttribute("name", "image_file");
			hiddenField_image_file.setAttribute("value", image_file);
			form.appendChild(hiddenField_image_file);
			
			document.body.appendChild(form);
			popup_windows[popup_windows_cnt] = window.open('', window_target,'location=no,height='+ window_height +',width='+ window_width +',scrollbars=no,status=no');
			form.submit();
			try{form.remove();}catch(e){}
			popup_windows_cnt++;
		}// ( End of ) => open_window_images_billing:function(image_file)
 
		
	}; // End of return
}(); // End of var AppUtility = function()

var decodeEntities = (function(){
  // this prevents any overhead from creating the object each time
  var element = document.createElement('div');

  function decodeHTMLEntities(str){
    if(str && typeof str === 'string'){
      // strip script/html tags
      str = str.replace(/<script[^>]*>([\S\s]*?)<\/script>/gmi, '');
      str = str.replace(/<\/?\w(?:[^"'>]|"[^"]*"|'[^']*')*>/gmi, '');
      element.innerHTML = str;
      str = element.textContent;
      element.textContent = '';
    }
    return str;
  }
  return decodeHTMLEntities;
})();
