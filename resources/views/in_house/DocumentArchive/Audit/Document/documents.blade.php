<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Documents </mark> Summary ssss </label>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <!-- <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="search_input_rr_number_{{$ObjectSuffix}}"> Folder Name: </label>
            <input type="text" value="{{trim(session('incoming_rr_number'))}}" class="form-control" id="search_input_rr_number_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="search_branch_code_{{$ObjectSuffix}}"> Status: </label>
            <select class="form-control" id="search_branch_code_{{$ObjectSuffix}}">
              <option value=""> ALL </option>
              <option> IN </option>
              <option> UNRETURN </option>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}">Date Created: </label>
            <div class='input-group' id='div_date_range_{{$ObjectSuffix}}'>
              <div class="input-group-append">
                <span class="input-group-text">
                  <i class="la la-calendar-check-o icon-lg"></i>
                </span>
              </div>
              <input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" placeholder="Select date range" readonly/>
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div> -->
      <div class="card-body">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="dt_documents_{{$ObjectSuffix}}">
        </table>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  "use strict";
  var index_document_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let ObjectSuffix;
    let CSRF_token;

    let table_name_documents;
    let dt_documents;
    let documents = []; 

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        table_name_documents = '#dt_documents_{{$ObjectSuffix}}'; 
        
        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();

        index_document_summary.init_date_object();
        index_document_summary.init_data_table_documents();
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_documents:function() {
        try{
          dt_documents = $(table_name_documents).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: true
            ,searching: true,
            scrollY: 500,
            scrollX: true
            ,pageLength: 50
            ,lengthMenu: [[30,50,100,250,500,-1], [30,50,100,250,500,"All"]]
            ,order: [[4,'desc']]
            ,columns:[
              { data: "group.name", title: "<b> GROUP </b>"}
              ,{ data: "reference_name", title: "<b> REFERENCE NAME </b>"}
              ,{ data: "reference_number", title: "<b> REFERENCE NUMBER </b>"}
              ,{ data: "status", title: "<b> STATUS </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ]
            ,columnDefs:[
              { targets: [0],width: 200 },
              { targets: [1], width: 40 },
              { targets: [2], width: 40 },
              { targets: [3],width: 40,
                render: function (data, type, row, meta) {
                  let background_color = (data === 'IN') ? 'success' : (data === 'UNRETURNED') ? 'warning' : (data === 'OUT') ? 'danger' : 'danger';
                  let status = (data === 'IN' || data === 'OUT' || data === 'UNRETURNED') ? data : 'ERROR';
                  return '<span class="label label-lg label-light-'+background_color+' label-inline"> '+status+' </span>';
                }
              },
              { targets: [4],width: 100, visible: true, searchable: false,"orderable": true,
                render: function (data, type, row, meta) {
                  return moment(data).format('Y MMMM DD HH:mm a');
                }
              },
              { targets: [5],width: 170, visible: false,searchable:false,"orderable": false },
              { targets: [6],width: 170, visible: false,searchable:false,"orderable": false }
            ] 
          });
          dt_documents.columns.adjust().draw();
          index_document_summary.get_data_documents();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_table_documents:function(pData) {
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- DATES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_date_object:function(){

        var server_date_now = "{{ Carbon\Carbon::now()->format('m/d/Y') }}";
        var date_start = ("{{ session('incoming_date_from','') == ''}}") ? moment(server_date_now).startOf('day').subtract(59,'days') : moment("{{ session('incoming_date_from') }}").startOf('day');
        var date_end = ("{{ session('incoming_date_to','') == ''}}") ? moment(server_date_now).endOf('day') : moment("{{ session('incoming_date_to') }}").endOf('day');

        $("#div_date_range_" + ObjectSuffix + " .form-control").val( date_start.format('MM/DD/YYYY') + ' - ' + date_end.format('MM/DD/YYYY') );
        $("#div_date_range_" + ObjectSuffix ).daterangepicker(
          { // (Begin) => Option
          ranges: {
            'Today':[moment(server_date_now).startOf('day'), moment(server_date_now).endOf('day')]
            ,'Last 7 Days':[moment(server_date_now).startOf('day').subtract(6, 'days'), date_end]
            ,'Last 15 Days':[moment(server_date_now).subtract(14, 'days'), date_end]
            ,'Last 30 Days':[moment(server_date_now).subtract(29, 'days'), date_end]
            ,'Month to Date':[moment(server_date_now).startOf('month'), date_end]
            ,'Last Month':[moment(server_date_now).subtract(1, 'month').startOf('month'), moment(server_date_now).subtract(1, 'month').endOf('month')]
            ,'Last 60 Days':[moment(server_date_now).subtract(59, 'days'), date_end]
            ,'Year to Date':[moment(server_date_now).startOf('year'), date_end]
            ,'Last Year to Date':[moment(server_date_now).subtract(1, 'year').startOf('year'), date_end]
            ,'StartDate to Cur. Date':[moment("2010/01/01").startOf('year'), date_end]
          }
          ,"showDropdowns": true
            ,"showWeekNumbers": false
            ,"timePicker": true
          ,"alwaysShowCalendars":true
          ,"autoApply":true
          ,"linkedCalendars":false
          ,"startDate": date_start
          ,"endDate": moment(server_date_now).endOf('day')
          ,"maxDate": moment(server_date_now).endOf('day')
          } // // (End) => Option
          ,function(start, end, label){
            $('#div_date_range_{{$ObjectSuffix}} .form-control').val( start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
          } // (End Of) => function(start, end, label)
        ).on('show.daterangepicker', function(ev, picker){
         var cTime = $(".calendar-time");
         var cLTime = $(cTime[0]).children();
         $.each(eval(cLTime), function (obj, val){
           $(val)
           .attr("disabled","disabled")
           .css({"cursor":"not-allowed"});
         });
         
         var cRTime = $(cTime[1]).children();
         $.each(eval(cRTime), function (obj, val){
            $(val)
           .attr("disabled","disabled")
           .css({"cursor":"not-allowed"});
         });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- GET DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_documents : function () {
        try{
          if(search_lookup==1){return;}
          search_lookup=1;
          if(xhr && xhr.readystate != 4) {xhr.abort();}
          MainApp.blockUI();
          xhr = $.ajax({
            type: "post",
            url: "{{url('/')}}/audit/archive/documents", 
            data: {
              _token: CSRF_token
            },
            success:function(response){
              search_lookup=0;
              MainApp.unblockUI();
              index_document_summary.fill_data_table_documents(response.data);
            }
            ,error: function(xhr, exception,errorThrown){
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
      },
    };
  }();
</script>

<script type="text/javascript">
  index_document_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Documents Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>