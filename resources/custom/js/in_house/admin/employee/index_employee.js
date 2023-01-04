"use strict";
var index_employee = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let config;
    let table_name;
    let dt_employee;
    
    let TBLRow_IDX_ACTION = 0, TBLRow_IDX_PHOTO = 1, TBLRow_IDX_LASTNAME = 2, TBLRow_IDX_FIRSTNAME = 3;
    let TBLRow_IDX_MIDDLENAME = 4, TBLRow_IDX_GENDER = 5, TBLRow_IDX_EMPPOSITION = 6, TBLRow_IDX_EMPSTATUS = 7;
    let TBLRow_IDX_LASTUPDATE = 8, TBLRow_IDX_RESPONSIBLE = 9, TBLRow_IDX_EMPID = 10, TBLRow_IDX_UUID = 11;
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    
    return{
        init:function(pConfig){
            config = pConfig;
            table_name = '#dt_index_' + config.object_suffix;		

            // Hide the StickyToolbar
            MainApp.hide_APP_StickyToolbar();
            
            $("#button_search_" + config.object_suffix).click(function(e){
                e.preventDefault();
                index_employee.init_search();
            });
            
            $("#text_emp_name_" + config.object_suffix).keypress(function(e){
                if(e.keyCode == 13){
                    e.preventDefault();
                    index_employee.init_search();
                }
            });
            
            index_employee.init_download_pdf();
            index_employee.init_download_excel();
            index_employee.init_date_object();
            index_employee.init_data_table();
            index_employee.init_data_table_action_buttons();
            index_employee.init_search();
        } // End of init:function(pconfig.object_suffix,pconfig.csrf_token,pBaseURL)
        
        ,init_download_pdf:function(){
            $("#href_pdf_" + config.object_suffix).click(function(e){
                if(search_lookup==1){return;}
                if (xhr && xhr.readystate != 4){xhr.abort();}
                MainApp.blockUI();
                xhr = $.ajax({
                    type: "post",
                    url: config.base_url + "/administration/employee/download/pdf", 
                    data: {
                        _token: config.csrf_token
                    },
                    success: function (response){
                        MainApp.unblockUI();
                        AppUtility.open_window(response.pdf_url,'emp',config.csrf_token);
                    }
                    ,error: function(xhr, exception,errorThrown){
                        let msg = '';
                        $('#div_PDFObject_loading').hide();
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
                }); // end of  xhr = $.ajax({ 
            }); // (End Of) =. $("#href_pdf_{{$config.object_suffix}}").click(function(e)
        } // (End Of) => init_download_pdf:function()
        
        ,init_download_excel:function(){
            $("#href_excel_" + config.object_suffix).click(function(e){
                e.preventDefault();
                try{
                    if (xhr && xhr.readystate != 4) {xhr.abort();}
                    MainApp.blockUI();
                    xhr = $.ajax({
                        cache: false,
                        timeout:0,
                        type: "post",
                        url: config.base_url + "/administration/employee/download/excel", 
                        data: {
                            _token: config.csrf_token
                            ,year:2020
                        },
                        success: function (response, textStatus, request){
                            MainApp.unblockUI();
                            if(response.Level=="Granted"){
                                let a = document.createElement("a");
                                a.href =   config.base_url + "/tmp/excel/" + response.excel_url;
                                a.download = "Employee.xlsx";
                                document.body.appendChild(a);
                                a.click();
                                a.remove();
                            }else{
                                MainApp.alertErrorBasic(response.Message);
                            }
                        }
                        ,error: function(xhr, exception,errorThrown){
                            let msg = '';
                            MainApp.unblockUI();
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
                            MainApp.alertErrorBasic(msg);
                        }
                    }); // end of  xhr = $.ajax({ 

                }catch(e){
                    MainApp.alertErrorBasic(e);
                }
            }); // (End  Of) => $("#button_search_{{$config.object_suffix}}").click(function(e)
        } // (End Of) =. init_download_excel:function()
        
        ,init_date_object:function(){
          $('#div_date_range_' + config.object_suffix).daterangepicker(
              { // (Begin) => Option
                ranges: {
                    'Today':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a"), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Last 7 Days':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(6, 'days'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Last 15 Days':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(14, 'days'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Last 30 Days':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(29, 'days'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Month to Date':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").startOf('month'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Last Month':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(1, 'month').startOf('month'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(1, 'month').endOf('month')]
                    ,'Last 60 Days':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(59, 'days'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Year to Date':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").startOf('year'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'Last Year to Date':[moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a").subtract(1, 'year').startOf('year'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                    ,'StartDate to Cur. Date':[moment(config.start_date,"YYYY/MM/DD h:mm:ss a").startOf('year'), moment(config.cur_date_time,"YYYY/MM/DD h:mm:ss a")]
                }
                ,"showDropdowns": true
                ,"showWeekNumbers": false
                ,"timePicker": true
                ,"alwaysShowCalendars":true
                ,"autoApply":true
                ,"linkedCalendars":false
                ,"startDate": config.start_date
                ,"endDate": config.date_to
                ,"maxDate": config.max_date
              } // // (End) => Option
              ,function(start, end, label){
                    $('#div_date_range_' + config.object_suffix + ' .form-control').val( start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
              } // (End Of) => function(start, end, label)
          ).on('show.daterangepicker', function(ev, picker){
             let cTime = $(".calendar-time");
             let cLTime = $(cTime[0]).children();
             $.each(eval(cLTime), function (obj, val){
                 $(val)
                 .attr("disabled","disabled")
                 .css({"cursor":"not-allowed"});
             });
             
             let cRTime = $(cTime[1]).children();
             $.each(eval(cRTime), function (obj, val){
                  $(val)
                 .attr("disabled","disabled")
                 .css({"cursor":"not-allowed"});
             });
          });
        } // ( End Of ) => init_date_range:function()
        
        ,init_search:function(){
            try{
                if(search_lookup==1){return;}
                let text_date = $('#div_date_range_' + config.object_suffix).data('daterangepicker');
                let date_from =  text_date.startDate.format('MM/DD/YYYY');
                let date_to =  text_date.endDate.format('MM/DD/YYYY');
               
                if(date_from == ""){
                    MainApp.alertErrorBasic("Parameter date from is missing!");
                    $('#text_date_' + config.object_suffix).focus();
                    return;
                }
                if(date_to == ""){
                    MainApp.alertErrorBasic("Parameter date to is missing!");
                    $('#text_date_' + config.object_suffix).focus();
                    return;
                }
                if( AppUtility.string_to_date(date_from) > AppUtility.string_to_date(date_to) ){
                    MainApp.alertErrorBasic("Invalid date range!");
                    $('#text_date_' + config.object_suffix).focus();
                    return;
                }
                
                search_lookup=1;
                if (xhr && xhr.readystate != 4) {xhr.abort();}
                MainApp.blockUI();
                xhr = $.ajax({
                    type: "post",
                    url: config.base_url + "/administration/employee", 
                    data: {
                        _token: config.csrf_token
                        ,date_from:date_from
                        ,date_to:date_to
                        ,emp_name:$("#text_emp_name_" + config.object_suffix).val().trim()
                    },
                    success:function(response){
                        search_lookup=0;
                        MainApp.unblockUI();
                        index_employee.fill_data_to_DataTable(response.rsList);
                    }
                    ,error:function(xhr, exception,errorThrown){
                        search_lookup=0;
                        MainApp.unblockUI();
                        let msg = '';
                        if (xhr.status === 0) {
                            msg = 'Not connected.\n Verify your Network.';
                        } else if (xhr.status == 404) {
                            msg = "Page not found!";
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
                        MainApp.alertErrorBasic(msg);
                    }
                }); // end of  xhr = $.ajax(
            }catch(e){
                MainApp.alertErrorBasic(e);
            }
        } // (End of) => init_search:function()
        
        ,fill_data_to_DataTable:function(rs){
             dt_employee
                 .search( '' )
                 .columns().search( '' )
                 .clear()
                 .draw();
            dt_employee.rows.add( rs ).draw( true );
        } //(End Of) => fill_data_to_DataTable:function()
        
        ,init_data_table:function(){
            try{
                  dt_employee = $(table_name).DataTable({
                    responsive: true
                    ,Destroy:true
                    ,"lengthMenu": [[10, 20,40, 50, -1], [10, 20,40,50, "All"]]
                    ,"order": [[TBLRow_IDX_LASTNAME,'asc'], [TBLRow_IDX_FIRSTNAME,'asc'] ] 
                    ,columns:[
                        { data: "ACTION", title: "<b>ACTION</b>"}
                        ,{ data: "PHOTO_PATH", title: ""}
                        ,{ data: "LASTNAME", title: "<b>LAST NAME</b>"}
                        ,{ data: "FIRSTNAME", title: "<b>FIRST TNAME</b>"}
                        ,{ data: "MIDDLENAME", title: "<b>MIDDLE NAME</b>"}
                        ,{ data: "GENDER", title: "<b>GENDER</b>"}
                        ,{ data: "EMPPOSITION", title: "<b>POSITION</b>"}
                        ,{ data: "EMPSTATUS", title: "<b>STATUS</b>"}
                        ,{ data: "LASTUPDATE", title: "<b>LASTUPDATE</b>"}
                        ,{ data: "RESPONSIBLE", title: "<b>RESPONSIBLE</b>"} 
                        ,{ data: "EMPID", title: "<b>EMPID</b>"}
                        ,{ data: "UUID", title: "<b>UUID</b>"} 
                    ]
                    ,columnDefs: [
                        {
                            targets:[TBLRow_IDX_ACTION],
                            width: 20, 
                            searchable:false,orderable: false,
                            render: function(data, type, full, meta){
                                return  "	<a href='javascript:;' class='btn btn-sm btn-clean btn-icon btn-Edit' title='Edit details'>" + 
                                        "		<i class='far fa-edit text-warning icon-md'></i>" + 
                                        "	</a>";
                            }
                        }
                        ,{
                            targets:[TBLRow_IDX_PHOTO],
                            width: 20, 
                            searchable:false,orderable: false,
                            render: function(data, type, full, meta){
                                let html = "";
                                if(full.link_user_avatar != ""){
                                    html = '<img src="' + config.base_url + '/storage/public/images/user/' + full.link_user_id + '/' + full.link_user_avatar  + '" width="32" height="32" />';
                                }else{
                                    html = '<img src="' + config.base_url + '/storage/public/avatar.png" width="32" height="32" />';
                                }
                                return  html;
                            }
                        }
                        ,{ targets: [TBLRow_IDX_EMPID,TBLRow_IDX_UUID], visible: false,searchable:false,"orderable": false }
                        ,{ targets: [TBLRow_IDX_GENDER],width: 40 }
                        ,{ targets: [TBLRow_IDX_EMPSTATUS],width: 65 }
                        ,{ targets: [TBLRow_IDX_LASTUPDATE],width: 85 }
                    ]
                 }); // (End Of) => dt_employee.DataTable
                 
                 dt_employee.columns.adjust().draw();
            }catch(e){
                MainApp.alertErrorBasic(e);
            }
        } // (End Of) => init_data_table:function()
        
        ,init_data_table_action_buttons:function(){
            jQuery(table_name + " tbody").on('click',"a.btn-Edit", function(e){
                let nRow = jQuery(this).parents('tr')[0];
                let aData = dt_employee.row( nRow ).data();
                
                let attr_href = document.createAttribute("attr-href"); attr_href.value = config.base_url + "/administration/employee/update";            
                let attr_onclick = document.createAttribute("onclick"); attr_onclick.value = "javascript:MainApp.setPage(this);";
                let attr_token2 = document.createAttribute("attr-token2"); attr_token2.value = aData.EMPID;
                
                let anchor = document.createElement("a");
                anchor.setAttributeNode(attr_href);
                anchor.setAttributeNode(attr_onclick);
                anchor.setAttributeNode(attr_token2);
                document.body.appendChild(anchor);
                anchor.click();
                anchor.remove();
            }); // (End Of) => jQuery(table_name + " tbody").on('click',"a.btn-Edit", function (e)
        } // (End Of) => init_data_table_action_buttons:function()
        
    }; // End of return
}(); // End of var index_employee = function()