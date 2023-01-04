<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Documents </mark> Summary</label>
    </div>
  </div>        
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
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
      </div>
      <div class="card-body">
        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_documents_{{$ObjectSuffix}}">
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
    let documents = [
        {
          "document_id": 1,
          "folder_id": 1,
          "prepared": "Extrjudicial Settlement of Estate with Sale (AGCR)",
          "bir": null,
          "actual": "3,800,000.00",
          "copies": "6 sets",
          "remarks": null,
          "status": "TEMP_OUT",
          "folder": {
            "folder_id": 1,
            "name":"Folder 12",
            "seller": "Jose Ibarrientos",
            "buyers": [
              { "buyes_id": 1, "folder_id": 1, "name": "Lorenzo Y. Rubinos Sr." },
              { "buyes_id": 2, "folder_id": 1, "name": "Lorenzo Y. Rubinos Sr." }
            ],
            "location_of_property": "Barrio of Mabaus, Carmen, Davao del Norte",
            "date_paid":"2021-12-05T16:00:00.000000Z"
          },
          "lastupdate": "2021-12-05T16:00:00.000000Z"          
        }
      ]; 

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
        index_document_summary.fill_data_table_documents(documents);
      },

      init_data_table_documents:function() {
        try{
          dt_documents = $(table_name_documents).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: true
            ,searching: true
            ,pageLength: 50
            ,lengthMenu: [[30,50,100,250,500,-1], [30,50,100,250,500,"All"]]
            ,order: [[8,'asc']]
            ,columns:[
              { data: "folder.name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "prepared", title: "<b> DOCUMENT PREPARED </b>"}
              ,{ data: "bir", title: "<b> BIR </b>"}
              ,{ data: "actual", title: "<b> ACTUAL </b>"}
              ,{ data: "copies", title: "<b> COPIES </b>"}
              ,{ data: "remarks", title: "<b> REMARKS </b>"}
              ,{ data: "status", title: "<b> STATUS </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ]
            ,columnDefs:[
              { targets: [0],width: 200 },
              { targets: [1], width: 400 },
              { targets: [2], width: 150, searchable:false, orderable: true },
              { targets: [3], width: 150, searchable:false, orderable: true },
              { targets: [4],width: 150, searchable:false, orderable: true },
              { targets: [6],width: 50,
                render: function (data, type, row, meta) {
                  let background_color;
                  let status;
                  if (data === 'IN') {
                    background_color = 'success';
                    status = 'IN';
                  } else if (data === 'TEMP_OUT') {
                    background_color = 'warning';
                    status = 'UNRETURNED';
                  } else {
                    background_color = 'danger';
                    status = 'ERROR';
                  }
                  return '<span class="label label-lg label-light-'+background_color+' label-inline"> '+status+' </span>';
                }
              },
              { targets: [7],width: 170, visible: true, searchable:false,"orderable": false,
                render: function (data, type, row, meta) { return moment(data).format('Y MMMM DD'); }
              },
              { targets: [8],width: 170, visible: false,searchable:false,"orderable": false },
              { targets: [9],width: 170, visible: false,searchable:false,"orderable": false }
            ] 
          });
          dt_documents.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_table_documents:function(pData) {
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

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
      }
    };
  }();
</script>

<script type="text/javascript">
  index_document_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Document Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>