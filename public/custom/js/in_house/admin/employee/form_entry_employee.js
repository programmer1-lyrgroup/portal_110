"use strict";
var emp_entry = function(){
    // --------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // --------------------------------------------------------------------------------
    let xhr;
    let request_lookup = 0;
    let dt_geomas_phil;
    let table_name_geomas_phil;
    let search_lookup_geomas_phil;
    let config;
    // --------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // --------------------------------------------------------------------------------
    
    let _maxLength=function(){
          jQuery("#text_fname_"+ config.object_suffix + ", #text_mname_"+ config.object_suffix + ", #text_lname_"+ config.object_suffix + ", #text_add_street_"+ config.object_suffix ).maxlength({
               threshold:2,
               placement: 'top-right',
               warningClass: "label label-warning label-rounded label-inline",
               limitReachedClass: "label label-success label-rounded label-inline"
          });
          
          jQuery("#text_religion_" + config.object_suffix).maxlength({
               threshold:2,
               placement: 'top-right',
               warningClass: "label label-warning label-rounded label-inline",
               limitReachedClass: "label label-success label-rounded label-inline",
               appendToParent: true
          });
    }; // (End Of) => let _maxLength=function()
    
    let _initFormValidationThenSubmit = function(){
        const entryForm = document.getElementById("form_employee_entry_" + config.object_suffix);
        const fv = FormValidation.formValidation(entryForm,{
            fields: config.form_validation_config
            , // (End Of) => fields:
            plugins:{
                trigger: new FormValidation.plugins.Trigger(),
                // Bootstrap Framework Integration
                bootstrap: new FormValidation.plugins.Bootstrap(),
            },
        }).on('core.form.validating', function(){
             //Do nothing for now
        });
        
        jQuery("#select_gender_" + config.object_suffix + ", #select_civil_status_" + config.object_suffix + ", #select_religion_" + config.object_suffix + ", #select_position_" + config.object_suffix + ", #select_employee_status_" + config.object_suffix + ", #select_department_" + config.object_suffix).select2({
            placeholder: "Select an option",
            allowClear: true
        }).on('change.select2', function(){
            let objID = "";
            try{objID =  $(this)[0].id;}catch(e){objID = ""}
            
            if(objID !=""){
                // Revalidate the select field
                fv.revalidateField(objID);
            }
        });
        
        jQuery("#select_modal_address_region_" + config.object_suffix).select2({
            placeholder: "Select an option",
            allowClear: true
        });
        
        jQuery("#text_bday_" + config.object_suffix).datepicker({
            autoclose: true
            ,changeMonth: true
            ,changeYear: true
            ,format: 'mm/dd/yyyy'
            ,orientation: "bottom auto"
            ,endDate: config.bday_max_date
        });
        jQuery("#text_bday_" + config.object_suffix).change(function(){
            fv.revalidateField("text_bday_" + config.object_suffix);
        });
        
        jQuery("#text_date_hired_" + config.object_suffix).datepicker({
            autoclose: true
            ,changeMonth: true
            ,changeYear: true
            ,format: 'mm/dd/yyyy'
            ,orientation: "bottom auto"
            ,endDate: config.date_hired_max_date
        });
        jQuery("#text_date_hired_" + config.object_suffix).change(function(){
            fv.revalidateField("text_date_hired_" + config.object_suffix);
        });
        
        jQuery("#text_bday_" + config.object_suffix + ", #text_date_hired_" + config.object_suffix).inputmask("mask", { "mask": "99/99/9999" });
        
        jQuery("#text_mobile_" + config.object_suffix).inputmask("mask", { "mask": "+63999 999 9999" });
        jQuery("#text_telno_" + config.object_suffix).inputmask("mask", { "mask": "(999) 999-9999" });
        
        /**************************************************************/
        /** Submit Button Handler			                                          ****/
        /**************************************************************/
        jQuery("#button_save_" + config.object_suffix).click(function(e){
            try{
                fv.validate().then(function(status){
                    if(status === 'Valid'){
                        submit_form();
                    }else{
                        MainApp.alertErrorBasic("You have some form errors, please check!");
                        MainApp.show_toastr_error("Error","You have some form errors, please check!");
                    }
                }); // (End Of) =>  fv.validate().then(function(status)
            }catch(e){
                MainApp.show_toastr_error("Error",e);
            }
        }); // (End Of) => jQuery("#button_save_" + config.object_suffix).click(function(e)
        
        function submit_form(){
            if(request_lookup == 1){
                MainApp.alertErrorBasic("Your request is being process, please wait!");
                MainApp.show_toastr_error("Error","Your request is being process, please wait!");
                return;
            }
            request_lookup = 1;
            if(xhr && xhr.readystate != 4){xhr.abort();}
            let ajax_url="";
            if(config.form_mode=="NEW"){
                ajax_url = config.base_url + "/administration/employee/new";
            }else{
                ajax_url = config.base_url + "/administration/employee/update";
            }
            MainApp.blockUI();
            xhr = $.ajax({
                type: "post",
                url: ajax_url, 
                data:{
                    _token: config.csrf_token
                    ,FORM_MODE: config.form_mode
                    ,empid: jQuery("#hidden_empid_" + config.object_suffix).val()
                    ,fname: jQuery("#text_fname_" + config.object_suffix).val()
                    ,mname: jQuery("#text_mname_" + config.object_suffix).val()
                    ,lname: jQuery("#text_lname_" + config.object_suffix).val()
                    
                    ,bday: jQuery("#text_bday_" + config.object_suffix).val()
                    ,gender: jQuery("#select_gender_" + config.object_suffix).val()
                    ,civil_status: jQuery("#select_civil_status_" + config.object_suffix).val()
                    ,religion: jQuery("#select_religion_" + config.object_suffix).val()
                    
                    ,mobile: jQuery("#text_mobile_" + config.object_suffix).val()
                    ,telno: jQuery("#text_telno_" + config.object_suffix).val()
                    ,email: jQuery("#text_email_" + config.object_suffix).val()
                    
                    ,date_hired: jQuery("#text_date_hired_" + config.object_suffix).val()
                    ,position: jQuery("#select_position_" + config.object_suffix).val()
                    ,employee_status: jQuery("#select_employee_status_" + config.object_suffix).val()
                    ,department: jQuery("#select_department_" + config.object_suffix).val()
                    
                    ,add_region: jQuery("#text_add_region_" + config.object_suffix).val()
                    ,add_province: jQuery("#text_add_province_" + config.object_suffix).val()
                    ,add_city_town: jQuery("#text_add_city_town_" + config.object_suffix).val()
                    ,add_barangay: jQuery("#text_add_barangay_" + config.object_suffix).val()
                    ,add_street: jQuery("#text_add_street_" + config.object_suffix).val()
                },success:function(response){
                    MainApp.unblockUI();
                    request_lookup = 0;
                    if(response.Level == "Granted"){
                        jQuery("#button_save_" + config.object_suffix).remove();
                        MainApp.alertInfoBasic(response.Message);
                    }else{
                        MainApp.alertErrorBasic(response.Message);
                        MainApp.show_toastr_error("Error",response.Message);
                    }
                },error: function(xhr, exception,errorThrown){
                    let msg = '';
                    if(xhr.status === 0){
                        msg = 'Not connected.\n Verify your Network.';
                    }else if (xhr.status == 404) {
                        msg = get_ajax_error_page(xhr.status);
                    }else if (xhr.status == 500) {
                        msg =  'Internal Server Error [500].';
                    }else if (exception === 'parsererror') {
                        msg = 'Requested JSON parse failed.';
                    }else if (exception === 'timeout') {
                        msg = 'Time out error.';
                    }else if (exception === 'abort') {
                        msg = 'Ajax request aborted.';
                    }else{
                        msg = 'Uncaught Error.\n' + xhr.responseText;
                    }
                    request_lookup = 0;
                    MainApp.unblockUI();
                    MainApp.alertErrorBasic(msg);
                    MainApp.show_toastr_error("Error",msg);
                }
            });
        } // (End Of) => function submit_form()
        
        
        /**************************************************************/
        /** (End Of) Submit Button Handler			                                          ****/
        /**************************************************************/
        
    }; // (End Of) => let _initFormValidationThenSubmit = function()
    
    let _search_geomas_phil = function(){
        if(search_lookup_geomas_phil==1){return;}
        if($("#select_modal_address_region_" + config.object_suffix).val().trim()==""){
            MainApp.alertErrorBasic("Region is missing!","select",$("#select_modal_address_region_" + config.object_suffix));
            return;
        }
        
        let address_city = $("#text_modal_address_city_" + config.object_suffix).val().trim();
        if(address_city==""){
            MainApp.alertErrorBasic("City/Town is missing!","input_text",$("#text_modal_address_city_" + config.object_suffix));
            return;
        }
        if(address_city.length<=1){
            MainApp.alertErrorBasic("City/Town requires at least two (2) characters!","input_text",$("#text_modal_address_city_" + config.object_suffix));
            return;
        }
        
        search_lookup_geomas_phil=1;
        if(xhr && xhr.readystate != 4){xhr.abort();}
        // Display LoadingOverlay
        jQuery("#div_modal_document_address_" + config.object_suffix).LoadingOverlay("show"); 
        xhr = $.ajax({
            type: "post",
            url: config.base_url + "/tools/geomas_phil_list_v2", 
            data: {
                _token: config.csrf_token
                , RegionCode: $("#select_modal_address_region_" + config.object_suffix).val()
                , City: address_city
                , Barangay:$("#text_modal_address_barangay_" + config.object_suffix).val()
            },
            success:function(response){
                jQuery("#div_modal_document_address_" + config.object_suffix).LoadingOverlay("hide"); 
                search_lookup_geomas_phil=0;
                
                emp_entry.fill_data_to_dt_geomas_phil(response.rs);
            }
            ,error: function(xhr, exception,errorThrown){
                let msg = '';
                search_lookup_geomas_phil=0;
                if (xhr.status === 0) {
                    msg = 'Not connected.\n Verify your Network.';
                } else if (xhr.status == 404) {
                    msg = 'Requested page not found. [404]';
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
                jQuery("#div_modal_document_address_" + config.object_suffix).LoadingOverlay("hide"); 
                MainApp.alertErrorBasic(msg);
            }
        }); // end of  xhr = $.ajax({ 
    }; // (End Of) => let _max_search_geomas_phil = function()
    
    let _initUpdateDisplayForm = function(){
        // EMPID, LASTNAME, FIRSTNAME, MIDDLENAME, GENDER, GENDER_TEXT, MOBILENO, TELNO, EMAIL, RELIGION, CIVILSTATUS, BIRTHDATE, REGION, 
        // PROVINCE, CITYTOWN, BARANGAY, ADDRESS, DATEHIRED, EMPPOSCODE, EMPPOSITION, EMPSTATUS,EMPSTATUS_CODE, DEPARTMENT_CODE, DEPARTMENT, PHOTO_PATH, ABOUT
        $.each(eval(config.rs_data),function(obj,val){
            $("#hidden_empid_" + config.object_suffix).val(val.EMPID);
            $("#text_fname_" + config.object_suffix).val(val.FIRSTNAME);
            $("#text_mname_" + config.object_suffix).val(val.MIDDLENAME);
            $("#text_lname_" + config.object_suffix).val(val.LASTNAME);
            $("#text_bday_" + config.object_suffix).val(val.BIRTHDATE);
            $("#select_gender_" + config.object_suffix).val(val.GENDER);
            $("#select_civil_status_" + config.object_suffix).val(val.CIVILSTATUS);
            $("#select_religion_" + config.object_suffix).val(val.RELIGION);
            
            $("#text_mobile_" + config.object_suffix).val(val.MOBILENO);
            $("#text_telno_" + config.object_suffix).val(val.TELNO);
            $("#text_email_" + config.object_suffix).val(val.EMAIL);
            
            $("#text_date_hired_" + config.object_suffix).val(val.DATEHIRED);
            $("#select_position_" + config.object_suffix).val(val.EMPPOSCODE);
            $("#select_employee_status_" + config.object_suffix).val(val.EMPSTATUS_CODE);
            $("#select_department_" + config.object_suffix).val(val.DEPARTMENT_CODE);
            
            $("#text_add_region_" + config.object_suffix).val(val.REGION);
            $("#text_add_province_" + config.object_suffix).val(val.PROVINCE);
            $("#text_add_city_town_" + config.object_suffix).val(val.CITYTOWN);
            $("#text_add_barangay_" + config.object_suffix).val(val.BARANGAY);
            $("#text_add_street_" + config.object_suffix).val(val.ADDRESS);
            
            return false;
        }); // close for  $.each(eval(rsSup),function(obj,val){
    }; // (End Of) => let _initUpdateDisplayForm = function()
    
    // Class definition
    let _empPhoto = function(){
        // Elements
        let avatar;
        let offcanvas;
        
        // Private functions
        let _initAside = function(){
            // Mobile offcanvas for mobile mode
            offcanvas = new KTOffcanvas('kt_profile_aside',{
                overlay: true,
                baseClass: 'offcanvas-mobile',
                //closeBy: 'kt_user_profile_aside_close',
                toggleBy:'kt_subheader_mobile_toggle'
            });
        }

        let _initForm = function() {
            avatar = new KTImageInput("emp_profile_avatar_" + config.object_suffix);
        }

        return{
            // public functions
            init:function(){
                _initAside();
                _initForm();
            }
        };
    }(); // (End Of) => let _empPhoto = function()
    
    let _empPhotoUpload = function(){
        // https://makitweb.com/how-to-upload-image-file-using-ajax-and-jquery/
        return{
            init:function(){
                jQuery("#button_emp_upload_" + config.object_suffix).click(function(e){
                    try{
                        let form_data = new FormData();
                        let files = jQuery("#profile_avatar_" + config.object_suffix)[0].files[0];
                        form_data.append('emp_photo',files);
                        form_data.append('_token', config.csrf_token);
                        form_data.append('empid', jQuery("#hidden_empid_" + config.object_suffix).val());
                        
                        MainApp.hide_toastr_error();
                        MainApp.blockUI();
                        jQuery.ajax({
                            url:config.base_url + "/administration/employee/upload/photo",
                            type: 'post',
                            data: form_data,
                            contentType:false,
                            processData:false,
                            success:function(response){
                                MainApp.unblockUI();
                                if(response.Level == "Granted"){
                                    MainApp.alertInfoBasic(response.Message);
                                }else{
                                    MainApp.show_toastr_error("Error",response.Message);
                                    MainApp.alertErrorBasic(response.Message);
                                }
                            }
                            ,error: function(xhr, exception,errorThrown){
                                let msg = '';
                                $("#div_PDFObject_loading").hide();
                                if (xhr.status === 0) {
                                    msg = 'Not connected.\n Verify your Network.';
                                } else if (xhr.status == 404) {
                                    msg = 'Requested page not found. [404]';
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
                                MainApp.unblockUI();
                                MainApp.alertErrorBasic(msg);
                            }
                        }); // (End Of) =>  jQuery.ajax({
                    }catch(e){
                        MainApp.show_toastr_error("Error",e);
                    }
                }); // (End Of) => jQuery("#button_emp_upload_" + config.object_suffix).click(function(e)

                jQuery("#profile_avatar_" + config.object_suffix).change(function(){
                    if(jQuery(this).val()){
                        jQuery("#button_emp_upload_" + config.object_suffix).removeAttr('disabled'); 
                    }else{
                        jQuery("#button_emp_upload_" + config.object_suffix).attr('disabled','disabled');
                    }
                });
            } // (End Of) => init:function()
        }; // (End Of) => return{
    }(); // (End Of) => let _empPhotoUpload = function()
    
    return{
        init:function(pConfig){
            config=pConfig;
            table_name_geomas_phil = "#dt_geomas_phil_" + config.object_suffix;
            
            if(config.form_mode == "NEW"){ jQuery("#div_emp_photo_" + config.object_suffix).hide(); } 
            emp_entry.init_modal_new_religion();
            emp_entry.init_modal_addresses();
            emp_entry.init_dt_geomas_phil();
            
            // Call JS Function _maxLength for maxlength input valivation
            if(config.form_mode=="UPDATE"){
                _initUpdateDisplayForm();
            } 
            
            _maxLength();
            _initFormValidationThenSubmit();
            
            if(config.form_mode=="UPDATE"){
                _empPhoto.init();
                _empPhotoUpload.init();
                
                // Show the StickyToolbar
                MainApp.show_APP_StickyToolbar("Employee",jQuery("#hidden_empid_" + config.object_suffix).val(),config.rs_history);
            }
            
        } // End of init:function(pObjectSuffix,pCSRF_token)
        
        ,init_modal_addresses:function(){
            jQuery("#div_modal_address_" + config.object_suffix).modal(
                {
                  backdrop:"static"
                  ,keyboard:true
                  ,focus:true
                  ,show:false
                }
            );
            
            jQuery("#button_modal_address_opener_" + config.object_suffix).click(function(e){
                e.preventDefault();
                jQuery("#div_modal_address_" + config.object_suffix).modal('toggle');
            });
            
            jQuery("#button_modal_address_search_" + config.object_suffix).click(function(e){
                e.preventDefault();
                try{
                    _search_geomas_phil();
                }catch(e){
                    MainApp.alertErrorBasic(e);
                }
            }); // (End Of)=>jQuery("#button_modal_address_search_" + config.object_suffix).click(function(e)
            
            $(table_name_geomas_phil).on('dblclick', 'tbody tr', function(e){
                e.preventDefault();
                try{
                    let jqTds =  $('>td',  $(this));
                    if(jqTds[0].className != "dataTables_empty"){
                        $("#text_add_province_" + config.object_suffix).val(jqTds[0].innerText.trim());
                        $("#text_add_city_town_" + config.object_suffix).val(jqTds[1].innerText.trim());
                        $("#text_add_barangay_" + config.object_suffix).val(jqTds[2].innerText.trim());
                        $("#text_add_region_" + config.object_suffix).val(jqTds[3].innerText.trim());
                        jQuery("#div_modal_address_" + config.object_suffix).modal('hide');
                    }
                }catch(e){
                    MainApp.alertErrorBasic(e);
                }
             });	 // (Close for) => $(table_name_geomas_phil).on('dblclick', 'tbody tr', function(e)
            
        } // (End Of) => init_modal_addresses:function()
        
        ,fill_data_to_dt_geomas_phil:function(rs){
             dt_geomas_phil
                 .search( '' )
                 .columns().search( '' )
                 .clear()
                 .draw();
            dt_geomas_phil.rows.add( rs ).draw( true );
            dt_geomas_phil.columns.adjust().draw();
        } //(End Of) => fill_data_to_DataTable:function()
        
        ,init_dt_geomas_phil:function(){
            let TBLRow_IDX_PROVICE = 0, TBLRow_IDX_CITY_TOWN = 1, TBLRow_IDX_BARANGAY = 2, TBLRow_IDX_REGION_NAME = 3;
            try{
                dt_geomas_phil = $(table_name_geomas_phil).DataTable({
                    responsive: false
                    ,Destroy:true
                    ,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
                    ,"order": [[TBLRow_IDX_PROVICE,'asc'], [TBLRow_IDX_CITY_TOWN,'asc'] ] 
                    ,columns:[
                        { data: "province_name", title: "<b>PROVICE</b>"}
                        ,{ data: "city_name", title: "<b>CITY/TOWN</b>"}
                        ,{ data: "barangay_name", title: "<b>BARANGAY</b>"}
                        ,{ data: "region_name", title: "<b>region_name</b>"}
                    ]
                    ,columnDefs: [
                        { targets: [TBLRow_IDX_PROVICE],width: 180}
                        ,{ targets: [TBLRow_IDX_CITY_TOWN],width: 180 }
                        ,{ targets: [TBLRow_IDX_REGION_NAME],width: 180,searchable:false,orderable: false,class:"hide_column" }
                    ]
                }); // (End Of) => dt_geomas_phil.DataTable
                dt_geomas_phil.columns.adjust().draw();
                 
                let list_wrapper = $(table_name_geomas_phil + "_wrapper");
                let div_row = $(list_wrapper).children();
                try{$(div_row[0]).attr("style", "margin-left:0px");}catch(e){}
                try{$(div_row[1]).attr("style", "margin-left:0px;overflow:auto;height:400px;");}catch(e){}
                try{$(div_row[2]).attr("style", "margin-left:0px");}catch(e){}
                try{$('select',div_row[0]).attr("disabled", "disabled"); }catch(e){}
                try{$(table_name_geomas_phil + "_length").hide(); }catch(e){}
            }catch(e){
                MainApp.alertErrorBasic(e);
            }
        } // (End Of) => init_dt_geomas_phil:function()
        
        ,init_modal_new_religion:function(){
            jQuery("#div_modal_new_religion_" + config.object_suffix).modal(
                {
                  backdrop:"static"
                  ,keyboard:true
                  ,focus:true
                  ,show:false
                }
            );
            
            jQuery("#select_religion_" + config.object_suffix).on('select2:select', function(e){
                let sel_val = jQuery("#select_religion_" + config.object_suffix).val();
                
                if(sel_val == "Add New"){
                    jQuery("#select_religion_" + config.object_suffix).val(null).trigger('change');
                    jQuery("#div_modal_new_religion_" + config.object_suffix).modal('toggle');
                }
            });
            
            jQuery("#div_modal_new_religion_" + config.object_suffix).on('shown.bs.modal', function(){
                jQuery("#text_religion_" + config.object_suffix).val("");
                jQuery("#text_religion_" + config.object_suffix).focus();
            });
            
            jQuery("#text_religion_" + config.object_suffix).unbind().keypress(function(e){
                if(e.keyCode ==13){
                    e.preventDefault();
                    jQuery("#button_add_modal_new_religion_" + config.object_suffix).click();
                }
            });
            
            jQuery("#button_add_modal_new_religion_" + config.object_suffix).click(function(e){
                e.preventDefault();
                let religion = jQuery("#text_religion_" + config.object_suffix).val().trim().toUpperCase();
                if(religion==""){
                    jQuery("#text_religion_" + config.object_suffix).val("");
                    MainApp.alertErrorBasic("The data is missing!","input_text",jQuery("#text_religion_" + config.object_suffix));
                    return false;
                }else if(religion.toUpperCase() == "ADD NEW"){
                    jQuery("#text_religion_" + config.object_suffix).val("");
                    MainApp.alertErrorBasic("Invalid data, Add New is a reserved word!","input_text",jQuery("#text_religion_" + config.object_suffix));
                    return false;
                }
                // Set the value, creating a new option if necessary
                if (jQuery("#select_religion_" + config.object_suffix).find("option[value='" + religion + "']").length) {
                    jQuery("#select_religion_" + config.object_suffix).val(religion).trigger('change');
                }else{ 
                    // Create a DOM Option and pre-select by default
                    let newOption = new Option(religion, religion, true, true);
                    // Append it to the select
                   jQuery("#select_religion_" + config.object_suffix).append(newOption).trigger('change');
                }
                
                jQuery("#div_modal_new_religion_" + config.object_suffix).modal('hide');
            });
            
        }// (End Of) => init_modal_new_religion:function()
    }; // (End Of) =>  return
}(); // (End Of) =>  var emp_entry = function()