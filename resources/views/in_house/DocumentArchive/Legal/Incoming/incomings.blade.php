<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Incoming </mark> Summary</label>
    </div>
    <div class="d-flex align-items-center flex-wrap mr-2">
      <button type="button" id="href_new_{{$ObjectSuffix}}" 
        @if($Incoming_New == 0) 
          class="btn btn-sm btn-secondary  mr-2"
          disabled="disabled" 
        @else
          class="btn btn-sm btn-success mr-2"
          onclick="javascript:MainApp.setPage(this);" 
          attr-href="{{url('/')}}/legal/archive/transaction/incoming/store"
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
        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_incomings_{{$ObjectSuffix}}">
        </table>
      </div>
    </div>
  </div>
</div>
 <!-- Modal -->
<div class="modal fade" id="div_modal_incoming_details_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="h5_modal_title_{{$ObjectSuffix}}"> INCOMING DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="form-group row">
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Actual Date Paid </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Folder Name </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> No. of Documents Attached </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-12">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <textarea class="form-control" disabled="disabled" rows="3"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label> <br>
            <label for="text_seller_{{$ObjectSuffix}}"> Jose Ibarrientos </label>
          </div>
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-12">
            <label for="text_seller_{{$ObjectSuffix}}"> Seller </label>
            <textarea class="form-control" disabled="disabled" rows="3"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <div class="col-6">
            <label for="text_seller_{{$ObjectSuffix}}"> Buyer/s </label>
            <ul class="list-unstyled">
              <li>
                <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
              </li>
              <li>
                <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
              </li>
              <li>
                <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
              </li>
              <li>Nulla volutpat aliquam velit
                  <ul>
                      <li>Phasellus iaculis neque</li>
                      <li>Purus sodales ultricies</li>
                  </ul>
              </li>
              <li>Aenean sit amet erat nunc</li>
              <li>Eget porttitor lorem</li>
            </ul>
          </div>
          <div class="col-6">
            <label> Reference Name <span class="text-danger">*</span></label>
            <input type="text" value="series" class="form-control" id="text_document_content_reference_name_{{$ObjectSuffix}}">
          </div>
        </div>
        <div class="form-group col-12 border">
          <div class="row">
            <div class="col-9 border-right">
              <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="table_document_content_{{$ObjectSuffix}}">
              </table>
            </div>
            <div class="col-3 pb-3" id="div_for_series_form_{{ $ObjectSuffix }}">
              <div class="pt-3">
                <label> REFERENCE NUMBER START </label>
                <input type="text" class="form-control" id="text_document_content_reference_number_start_{{$ObjectSuffix}}">
              </div>
              <div class="pt-3 pb-3">
                <label> REFERENCE NUMBER END </label> 
                <input type="text" class="form-control" id="text_document_content_reference_number_end_{{$ObjectSuffix}}">
              </div>
              <button type="button" id="button_add_document_content_{{$ObjectSuffix}}" class="btn btn-primary btn-block"> ADD </button>
            </div>
            <div class="col-3 pb-3" id="div_for_others_form_{{ $ObjectSuffix }}">
              <div class="pt-3 pb-3">
                <label> REFERENCE NUMBER </label>
                <input type="text" class="form-control" id="text_document_content_reference_number_{{$ObjectSuffix}}">
              </div>
              <button type="button" id="button_add_document_content_{{$ObjectSuffix}}" class="btn btn-primary btn-block"> ADD </button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  "use strict";
  var index_incoming_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let ObjectSuffix;
    let CSRF_token;

    let table_name_incomings;
    let dt_incomings;
    let incomings = [
        {
          "document_id": 1,
          "seller": "Jose Ibarrientos",
          "buyers": [{"name": 'Alexander Gregory C. Rubinos and Charleen C. Rubinos' },{"name": 'DELIVERY RECEIPTS' },{"name": 'DELIVERY RECEIPTS' }],
          "location": "Barrio of Mabaus, Carmen, Davao del Norte",
          "actual_paid":"2021-12-05T16:34:00.000000Z",
          "documents": [{'id': 1}],
          "folder": {"name": "12"},
          
          "branch_code":"BCS",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
          "contents": [
            { "document_content_id": 1, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" },
          ],
          "lastupdate": "2021-12-05T16:00:00.000000Z"
        },
        {
          "document_id": 1,
          "seller": "Jose Ibarrientos",
          "buyers": [{"name": 'Alexander Gregory C. Rubinos' }],
          "location": "Barrio of Mabaus, Carmen, Davao del Norte",
          "actual_paid":"2021-12-05T16:34:00.000000Z",
          "documents": [{'id': 2},{'id': 5},{'id': 6}],
          "folder": {"name": "13"},

          "branch_code":"BCS",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
          "contents": [
            { "document_content_id": 2, "document_id": 1, "reference_name": "series", "reference_number_end": "474", "reference_number_start": "50" }
          ],
          "lastupdate": "2021-12-05T16:00:00.000000Z"
        },
        {
          "document_id": 1,
          "seller": "Jose Ibarrientos",
          "buyers": [{"name": 'Lorenzo Y. Rubinos SR.' },{"name": 'LYR Aqua Culture Corp.' }],
          "location": "Barrio of Mabaus, Carmen, Davao del Norte",
          "actual_paid":"2021-12-05T16:34:00.000000Z",
          "documents": [{'id': 3},{'id': 4}],
          "folder": {"name": "9"},

          "branch_code":"BCS",
          "branch": { "bchdept_code": 'BCS', "branch_dept": 'BINOS CORP SAMAL', "business_unit": 'MARKETING' },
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
        table_name_incomings = '#dt_incomings_{{$ObjectSuffix}}'; 
        
        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();
        
        // init date range
        index_incoming_summary.init_date_object();
        
        // init tables
        index_incoming_summary.init_data_table_incomings();
        index_incoming_summary.fill_data_table_incomings(incomings);
        
        // init modals
        index_incoming_summary.init_modal_details();

      },

      init_data_table_incomings:function() {
        try{
          dt_incomings = $(table_name_incomings).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,"lengthMenu": [[-1], ["All"]]
            ,"order": [[7,'asc']]
            ,columns:[
              {
                data: null,
                defaultContent: `
                  <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                    <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                      <button class="btn btn-light-primary btn-icon" id="button_edit_incoming_details" title='Show folder'><i class="la la-file-text-o"></i></button>
                      <button class="btn btn-light-warning btn-icon" title='Edit folder'><i class="far fa-edit"></i></button>
                    </div>
                  </div>
                `,
                title: "<b>ACTION</b>"
              }
              ,{ data: "seller", title: "<b> NAME OF SELLER </b>"}
              ,{ data: "buyers", title: "<b> BUYER/s </b>"}
              ,{ data: "location", title: "<b> LOCATION OF PROPERTY </b>"}
              ,{ data: "actual_paid", title: "<b> ACTUAL DATE PAID </b>"}
              ,{ data: "documents", title: "<b> DOCUMENT ATTACHED </b>"}
              ,{ data: "folder.name", title: "<b> FOLDER NAME </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "document_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ]
            ,columnDefs:[
              { targets: [0], width: 25, searchable:false, orderable: false },
              { targets: [1],width: 180 },
              { targets: [2], width: 150,
                render: function (data, type, row, meta) {
                  if (data.length === 1) {
                    return data[0].name;
                  } else {
                    return data.length + ' buyers'
                  }
                }
              },
              { targets: [3], width: 400 },
              { targets: [4], width: 180, searchable:false, orderable: false,
                render: function(data, type, full, meta){
                  return moment(data).format(' Y MMMM DD');
                }
              },
              { targets: [5],width: 200,
                render: function (data, tpye, row, meta) {
                  return data.length + ' attached';
                }
              },
              { targets: [6], width: 100 },
              { targets: [7],width: 170, visible: true,searchable:false,"orderable": true,
                render: function(data, type, full, meta){
                  return moment(data).format(' Y MMMM DD');
                }
              },
              { targets: [8],width: 170, visible: false,searchable:false,"orderable": false },
              { targets: [9],width: 170, visible: false,searchable:false,"orderable": false }
            ]
          });
          dt_incomings.columns.adjust().draw();
          index_incoming_summary.action_data_table_incomings();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_table_incomings:function(pData) {
        dt_incomings.search('').columns().search('').clear().draw();
        dt_incomings.rows.add(pData).draw(true);
      },

      action_data_table_incomings:function () {
        jQuery(table_name_incomings + " tbody").on('click',"button#button_edit_incoming_details", function(e){
          var nRow = jQuery(this).parents('tr')[0];
          var aData = dt_incomings.row( nRow ).data();

          // call modal
          MainApp.unblockUI();
          jQuery("#div_modal_incoming_details_" + ObjectSuffix).modal('toggle');
        });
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
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal_details:function(){
        jQuery("#div_modal_incoming_details_" + ObjectSuffix).modal({
          backdrop:"static"
          ,keyboard:true
          ,focus:true
          ,show:false
        });
      }
    };
  }();
</script>

<script type="text/javascript">
  index_incoming_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Document Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>