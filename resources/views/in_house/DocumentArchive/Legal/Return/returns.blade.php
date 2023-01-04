<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Return Document </mark> Summary</label>
    </div>
    <div class="d-flex align-items-center flex-wrap mr-2">
      <button type="button" id="href_new_{{$ObjectSuffix}}" 
        @if($Return_New == 0) 
          class="btn btn-sm btn-secondary  mr-2"
          disabled="disabled" 
        @else
          class="btn btn-sm btn-success mr-2"
          onclick="javascript:MainApp.setPage(this);" 
          attr-href="{{url('/')}}/legal/archive/transaction/return/store"
        @endif 
        >
        <i class="la la-plus"></i> New
      </button>
    </div>
  </div>        
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="search_input_rr_number_{{$ObjectSuffix}}"> Seller's Name: </label>
            <input type="text" value="{{trim(session('incoming_rr_number'))}}" class="form-control" id="search_input_rr_number_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}"> Range Actual Date Paid: </label>
            <div class='input-group' id='div_date_range_{{$ObjectSuffix}}'>
              <input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" placeholder="Select date range" readonly/>
            </div>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}"> Range Date Created: </label>
            <div class='input-group' id='div_date_range_{{$ObjectSuffix}}'>
              <input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" placeholder="Select date range" readonly/>
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_returns_{{$ObjectSuffix}}">
        </table>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  "use strict";
  var index_return_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let ObjectSuffix;
    let CSRF_token;

    let table_name_returns;
    let dt_returns;
    let returns = [
        {
          "document_id": 1,
          "date": "2021-12-05T16:00:00.000000Z",
          "type_code": "D_T_8",
          "branch_code":"BCS",
          "status":"IN_code_lib",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
          "document_type": { "LibCode": 'D_T_8', "Description": 'DELIVERY RECEIPTS' },
          "locations": [{ "document_id": 1, "document_location_id": 1, "name": "Rack 7, column 2, row 2" }],
          "contents": [
            { "document_content_id": 1, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" },
          ],
          "lastupdate": "2021-12-05T16:00:00.000000Z"
        },
        {
          "document_id": 1,
          "date": "2021-12-05T16:00:00.000000Z",
          "type_code": "D_T_8",
          "branch_code":"BCS",
          "status":"IN_code_lib",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
          "document_type": { "LibCode": 'D_T_8', "Description": 'DELIVERY RECEIPTS' },
          "locations": [{ "document_id": 1, "document_location_id": 1, "name": "Rack 7, column 2, row 2" }],
          "contents": [
            { "document_content_id": 2, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" }
          ],
          "lastupdate": "2021-12-05T16:00:00.000000Z"
        },
        {
          "document_id": 1,
          "date": "2021-12-05T16:00:00.000000Z",
          "type_code": "D_T_8",
          "branch_code":"BCS",
          "status":"IN_code_lib",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
          "document_type": { "LibCode": 'D_T_8', "Description": 'DELIVERY RECEIPTS' },
          "locations": [{ "document_id": 1, "document_location_id": 1, "name": "Rack 7, column 2, row 2" }],
          "contents": [
            { "document_content_id": 2, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" }
          ],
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
        table_name_returns = '#dt_returns_{{$ObjectSuffix}}'; 
        
        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();

        index_return_summary.init_date_object();
        index_return_summary.init_data_table_returns();
        index_return_summary.fill_data_table_returns(returns);
      },

      init_data_table_returns:function() {
        try{
          dt_returns = $(table_name_returns).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[6,'asc']]
            ,columns:[
              {
                data: null,
                defaultContent: `
                <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                  <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                    <a href='javascript:;' class="btn btn-light-primary btn-icon" title='Show folder'><i class="la la-file-text-o"></i></a>
                    <a href='javascript:;' class="btn btn-light-warning btn-icon" title='Edit folder'><i class="far fa-edit"></i></a>
                  </div>
                </div>
                `,
                title: "<b>ACTION</b>"
              }
              ,{ data: "date", title: "<b> SELLER NAME </b>"}
              ,{ data: "document_type.Description", title: "<b> BUYER NAME/S </b>"}
              ,{ data: "lastupdate", title: "<b> LOCATION OF PROPERTY </b>"}
              ,{ data: "contents", title: "<b> ACTUAL DATE PAID </b>"}
              ,{ data: "locations[0].name", title: "<b> DOCUMENT ATTACHED </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ]
            ,columnDefs:[
              { targets: [0], width: 25, searchable:false, orderable: false },
              { targets: [1],width: 100,
                render: function(data, type, full, meta){
                  return moment(data).format('Y MMMM');
                }
              },
              { targets: [2], width: 210 },
              { targets: [3], width: 210 },
              { targets: [4], width: 150, searchable:false, orderable: false,
                render: function(data, type, full, meta){
                  let content = '';
                  let retHtml =  '';
                  // return data;
                  if (data.length >= 1) {
                    $.each(data, function(index, item) { content += item.reference_number_start+'-'+item.reference_number_end+'<br>' });
                    retHtml = content;
                  } else {
                    retHtml = null;
                  }
                  return retHtml;
                }
              }
              ,{ targets: [5],width: 170 }
              ,{ targets: [6],width: 170, visible: true,searchable:false,"orderable": true,
                render: function(data, type, full, meta){
                  return moment(data).format('MMMM DD, Y');
                } }
              ,{ targets: [7],width: 170, visible: false,searchable:false,"orderable": false }
              ,{ targets: [8],width: 170, visible: false,searchable:false,"orderable": false }
            ]
          });
          dt_returns.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_table_returns:function(pData) {
        dt_returns.search('').columns().search('').clear().draw();
        dt_returns.rows.add(pData).draw(true);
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
  index_return_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Return Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>