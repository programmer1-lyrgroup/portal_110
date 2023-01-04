<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Operation Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/transactions"> Transactionsffff </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="#" class="btn btn-light-success font-weight-bolder btn-sm mr-lg-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
          <ul class="navi navi-hover py-5">
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> TRANSACTION </span>
            </li>
            <li class="navi-item">
              <a href="#" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/transaction/store/tt001">
                <span class="navi-icon"><i class="flaticon-folder-4 text-success"></i></span>
                <span class="navi-text"> Incoming </span>
              </a>
            </li>
            <li class="navi-separator my-3"></li>
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Export Documents </span>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="button_print_report_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="mdi mdi-printer mdi-24px text-info mr-2"></i></span>
                <span class="navi-text"> Print Report  </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <!-- <div class="d-flex align-items-center flex-wrap mr-2">
      FOR BORROWING AND RETURN DOCUMENT FUNCTIONS
      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
           Metronic::getSVG('media/svg/icons/Shopping/Settings.svg','svg-icon-md')  CREATE TRANSACTION
        </button>
        <div class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/audit/archive/transaction/store/tt001">
            <i class="la la-file-archive icon-lg text-success mr-2"></i> INCOMING
            <i class="la la-file-medical icon-lg text-success mr-2"></i> INCOMING
          </button>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/audit/archive/transaction/store/tt001">
            <i class="la la-plus-square-o icon-lg text-primary mr-2"></i> INSERT DOCUMENTS
          </button>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/audit/archive/transaction/store/tt002">
            <i class="la la-file-import icon-lg text-info mr-2"></i> RETURN
          </button>
          <div class="dropdown-divider"></div>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/audit/archive/transaction/store/tt003">
            <i class="la la-file-export icon-lg text-warning mr-2"></i> BORROW
          </button>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/audit/archive/transaction/store/tt004">
            <i class="la la-file-export icon-lg text-danger mr-2"></i> OUTGOING
            <i class="la la-file-excel icon-lg text-danger mr-2"></i> OUTGOING
          </button>
        </div>
      </div>
    </div> -->
  </div>        
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_search_rr_number_{{$ObjectSuffix}}"> Reference Number: </label>
            <input type="text" placeholder="Reference Number" class="form-control" id="text_search_rr_number_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_search_received_by_{{$ObjectSuffix}}"> Received By: </label>
            <input type="text" placeholder="Name" class="form-control" id="text_search_received_by_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_search_submitted_by_{{$ObjectSuffix}}"> Submitted By: </label>
            <input type="text" placeholder="Name" class="form-control" id="text_search_submitted_by_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_search_type_{{$ObjectSuffix}}"> Type of Transaction: </label>
            <select class="form-control" id="text_search_type_{{$ObjectSuffix}}">
              <option value=""> ALL </option>
              <option value="INCOMING"> INCOMING </option>
              <!-- <option value="INSERT"> INSERT </option> -->
              <option value="RETURN"> RETURN </option>
              <option value="BORROW"> BORROW </option>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_date_range_{{$ObjectSuffix}}"> Date Created (Range): </label>
            <div class='input-group' id='div_date_created_range_{{$ObjectSuffix}}'>
              <input type='text' class="form-control form-control-solid" id="text_date_range_{{$ObjectSuffix}}" placeholder="Select date range" readonly/>
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_transactions_{{$ObjectSuffix}}">
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Modal Transaction Detials -->
<div class="modal fade" id="div_modal_transaction_details_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target text-uppercase" id="text_status_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 100px;"></div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Transaction Details2 </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="form-group row mb-2">
          <div class="col-6">
            <label for="text_detail_rr_number_{{$ObjectSuffix}}" id="label_detail_rr_number_{{$ObjectSuffix}}"> RR Number </label>
            <input type="text" class="form-control" id="text_detail_rr_number_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label for="text_detail_rr_date_{{$ObjectSuffix}}"> RR Date </label>
            <input type="text" class="form-control" id="text_detail_rr_date_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-6">
            <label for="text_confirmed_by_{{$ObjectSuffix}}" id="label_confirmed_by_{{$ObjectSuffix}}"> Encoder Name </label>
            <input type="text" class="form-control" id="text_confirmed_by_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label for="text_purpose_{{$ObjectSuffix}}"> Submitted By </label>
            <input type="text" class="form-control" id="text_purpose_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-12">
            <label for="text_details_remarks_{{$ObjectSuffix}}"> Remarks </label>
            <input type="text" class="form-control" id="text_details_remarks_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <hr class="dotted">
        <div class="row mb-2">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold"> DOCUMENTS </h3>
          </div>
        </div>
        <div class="row mb-2">
          <div class="col-5">
            <div class="form-group row mb-1">
              <div class="col-12">
                <label class="pb-1"> Documet Type </label>
                <div class="border p-5" id="text_details_doctypes_{{$ObjectSuffix}}"></div>
              </div>
            </div>
          </div>
          <div class="col-7">
            <div class="form-group row mb-2">
              <div class="col-12">
                <label for="text_detail_branch_{{$ObjectSuffix}}"> Branch </label>
                <input type="text" class="form-control" id="text_detail_branch_{{$ObjectSuffix}}" disabled>
              </div>
            </div>
            <div class="form-group row mb-2">
              <div class="col-12">
                <label for="text_detail_business_unit_{{$ObjectSuffix}}"> Business Unit </label>
                <input type="text" class="form-control" id="text_detail_business_unit_{{$ObjectSuffix}}" disabled>
              </div>
            </div>
            <div class="form-group row mb-2">
              <div class="col-12">
                <label for="text_detail_month_year_{{$ObjectSuffix}}"> Month Year </label>
                <input type="text" class="form-control" id="text_detail_month_year_{{$ObjectSuffix}}" disabled>
              </div>
            </div>
            <div class="form-group row mb-2">
              <div class="col-12">
                <label for="text_details_location_{{$ObjectSuffix}}"> Location </label>
                <input type="text" class="form-control" id="text_details_location_{{$ObjectSuffix}}" disabled>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-info font-weight-bold" id="transaction_detial_print_{{$ObjectSuffix}}"><i class="fas fa-print"></i> Print </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var index_transactions_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let ObjectSuffix;
    let CSRF_token;

    let table_name_transactions;
    let table_name_transaction_attached_groups;

    let dt_transactions;
    let dt_transaction_attached_groups;

    let transaction_rr_number = ''; 
    let transaction_type = ''; 
    let transaction_received_by = ''; 
    let transaction_submitted_by = ''; 

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        table_name_transactions = '#dt_transactions_' + ObjectSuffix; 
        table_name_transaction_attached_groups = '#dt_transaction_attached_groups_' + ObjectSuffix;
        
        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();

        // +++++ init TEST DATA +++++++++++++++++++++++++++++++
        // index_transactions_summary.get_test_data();
        
        // +++++ init date range +++++++++++++++++++++++++++++++
        index_transactions_summary.init_date_object("#div_date_created_range_" + ObjectSuffix);
        
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        index_transactions_summary.init_data_table_transactions().then( () => {
          index_transactions_summary.get_data_transactions();
        });
        index_transactions_summary.init_data_table_transaction_attached_groups();
        
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        index_transactions_summary.init_modal_transaction_details();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_search_" + ObjectSuffix).on("click",function() {
          index_transactions_summary.get_data_transactions();
        });

        jQuery("#button_print_report_" + ObjectSuffix).on("click", async function() {
          await axios("{{url('/')}}/audit/archive/transaction/dayEndReport", {
            method: "post",
            headers: {
              'Content-type': 'application/json',
              'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
            }
          }).then(response => {
            // console.log(response.data);
            AppUtility.open_window(response.data.data,'emp',CSRF_token);
          }).catch(error => { console.log(error); });
        });

        jQuery(`#transaction_detial_print_${ObjectSuffix}`).on("click", async function() {
          await axios("{{url('/')}}/audit/archive/transaction/receipt", {
            method: "post",
            headers: {
              'Content-type': 'application/json',
              'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
            },
            data: JSON.stringify({
              transaction_id: jQuery(`#transaction_detial_print_${ObjectSuffix}`).attr("transaction_id")
            })
          }).then(response => {
            AppUtility.open_window(response.data.data,'emp',CSRF_token);
          }).catch(error => { console.log(error); });
        });
        
        // +++++ CHANGE function ++++++++++++++++++++++++++++++

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        
        // +++++ CHANGE function ++++++++++++++++++++++++++++++

      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_transactions: async function() {
        try{
          dt_transactions = $(table_name_transactions).DataTable({
            responsive: true
            ,Destroy:true
            ,paging: false
            ,searching: false
            ,lengthMenu: [[-1], ["All"]]
            ,order: [[6,'desc']]
            ,columns:[
              {
                data: null,
                defaultContent: `
                  <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                    <button class="btn btn-light-primary btn-icon" id="button_edit_incoming_details" title='Show folder'>
                      <i class="la la-file-text-o"></i>
                    </button>
                  </div>`,
                  // <button class="btn btn-light-warning btn-icon" title='Edit folder'><i class="far fa-edit"></i></button>
                title: "<b>ACTION</b>"
              }
              ,{ data: "reference_number", title: "<b> REF MUMBER </b>"}
              ,{ data: "reference_date", title: "<b> REF DATE </b>"}
              ,{ data: "received_by", title: "<b> RECEIVED BY </b>"}
              ,{ data: "submitted_by", title: "<b> SUBMITTED BY </b>"}
              ,{ data: "type", title: "<b> TYPE </b>"}
              ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
              ,{ data: "transaction_id", title: "<b>IDs</b>"}
              ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
            ]
            ,columnDefs:[
              { targets: [0], width: 25, searchable:false, orderable: false },
              { targets: [1], width: 90 },
              { targets: [2], width: 80,
                render: function(data, type, full, meta){
                  return moment(data).format('Y-MM-DD');
                }
              },
              { targets: [3], width: 100, searchable: true, orderable: true },
              { targets: [4], width: 100, searchable: true, orderable: true },
              { targets: [5], width: 50,
                render: function (data, type, row, meta) {
                  if (data === 'INCOMING') {
                    return '<span class="label label-lg label-light-success label-inline"> INCOMING </span>';
                  } else if (data === 'RETURN') {
                    return '<span class="label label-lg label-light-info label-inline"> RETURN </span>';
                  } else if (data === 'BORROW') {
                    return '<span class="label label-lg label-light-warning label-inline"> BORROW </span>';
                  } else {
                    return '<span class="label label-lg label-light-danger label-inline">'+((data === 'OUTGOING')? "OUTGOING" : "Error")+'</span>';
                  }
                }
              },
              { targets: [6],width: 80, visible: true,searchable:false,"orderable": true,
                render: function(data, type, full, meta){
                  return moment(data).format('Y-MM-DD HH:mm');
                }
              },
              { targets: [7],width: 170, visible: false,searchable:false,"orderable": false },
              { targets: [8],width: 170, visible: false,searchable:false,"orderable": false }
            ]
          });
          dt_transactions.columns.adjust().draw();
          index_transactions_summary.action_data_table_transactions();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_table_transactions:function(pData) {
        dt_transactions.search('').columns().search('').clear().draw();
        dt_transactions.rows.add(pData).draw(true);
      },

      action_data_table_transactions:function () {
        jQuery(table_name_transactions + " tbody").on('click',"button#button_edit_incoming_details", function(e){
          var nRow = jQuery(this).parents('tr')[0];
          var aData = dt_transactions.row( nRow ).data();
          console.log(aData);

          jQuery("#label_confirmed_by_" + ObjectSuffix)
            .text((aData.type === 'INCOMING')?"Encoder Name":(aData.type === 'BORROW')?"Borrower":(aData.type === 'RETURN')?"Return By": "ConfirmedBy");
          jQuery("#text_detail_rr_number_" + ObjectSuffix).val(aData.reference_number);
          jQuery("#text_detail_rr_date_" + ObjectSuffix).val(moment(aData.reference_date).format('MMMM DD, Y'));
          jQuery("#text_details_remarks_" + ObjectSuffix).val(aData.remarks);
          jQuery("#text_detail_branch_" + ObjectSuffix).val(`${aData.groups[0].branch.company} - ${aData.groups[0].branch.branch_dept}`);
          jQuery("#text_detail_business_unit_" + ObjectSuffix).val(`[${aData.groups[0].branch.bu_code_alpha}] - ${aData.groups[0].branch.business_unit}`);
          jQuery("#text_detail_month_year_" + ObjectSuffix).val(moment(aData.groups[0].month_year).format('MMMM Y'));
          jQuery("#text_details_location_" + ObjectSuffix).val(aData.groups[0].location);
          jQuery("#text_confirmed_by_" + ObjectSuffix).val(aData.received_by);
          jQuery("#text_purpose_" + ObjectSuffix).val(aData.submitted_by);
          jQuery("#text_status_" + ObjectSuffix).removeClass("bg-sucess bg-primary bg-warning bg-info bg-danger");
          jQuery("#text_status_" + ObjectSuffix)
            .addClass((aData.type === 'INCOMING') ? "bg-success": (aData.type === 'BORROW') ? "bg-warning":(aData.type === 'RETURN') ? "bg-info": "bg-danger")
            .text(aData.type);

          $(`#transaction_detial_print_${ObjectSuffix}`).attr("transaction_id", aData.transaction_id);

          // sort group by doctype
          aData.groups.sort(function(a, b) {
            var textA = a.document_type.Description.toLowerCase();
            var textB = b.document_type.Description.toLowerCase();

            if (textA < textB) return -1; 
            if (textA > textB) return 1;
            return 0; 
          });
          
          $(`#text_details_doctypes_${ObjectSuffix}`).html("");
          jQuery.each(aData.groups, function (index, value) {
            let comment = (value.comment) ? 'Comment: '+ value.comment.description : '';
            jQuery("#text_details_doctypes_" + ObjectSuffix).append(`
              <div class="d-flex align-items-center pb-2">
                <div class="d-flex flex-column flex-grow-1">
                  <p class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                    <span class="badge border border-dark"> ${value.document_type.Description} </span>
                  </p>
                  <span class="text-dark-50 font-weight-normal font-size-sm"> ${comment} </span>
                </div>
              </div>
            `);
          });

          index_transactions_summary.fill_data_transaction_attached_group(aData.groups);
          jQuery("#div_modal_transaction_details_" + ObjectSuffix).modal('toggle');
        });
      },

      init_data_table_transaction_attached_groups:function() {
        try{
          dt_transaction_attached_groups = $(table_name_transaction_attached_groups).DataTable({
            responsive: false,
            Destroy:true,
            paging: true,
            searching: true,
            pageLength: 50,
            lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
            order: [[0,'asc']],
            columns:[
              { data: "gourp_id", title: "<b> # </b>"},
              { data: "branch.business_unit", title: "<b> BUSINESS UNIT </b>"},
              { data: "branch.branch_dept", title: "<b> BRANCH </b>"},
              { data: "document_type.Description", title: "<b> DOCUMENT TYPE </b>"},
              { data: "month_year", title: "<b> MONTH YEAR </b>"}
            ]
            ,columnDefs:[
              { targets: [0], width: 2, searchable: false,
                render: function (data, type, row, meta) { return meta.row + 1; }
              },
              { targets: [1], className: "text-nowrap" },
              { targets: [2] },
              { targets: [3] },
              { targets: [4], visible: true, searchable: false, orderable: true,
                render: function(data, type, full, meta){
                  return moment(data).format('MMMM Y');
                }
              }
            ] 
          });
          dt_transaction_attached_groups.columns.adjust().draw();
        }catch(e){
          MainApp.alertErrorBasic(e);
        }
      },
      
      fill_data_transaction_attached_group:function(pData) {
        dt_transaction_attached_groups.search('').columns().search('').clear().draw();
        dt_transaction_attached_groups.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- DATES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_date_object:function(pDivId){
        var server_date_now = "{{ Carbon\Carbon::now()->format('m/d/Y') }}";
        var date_start = moment(server_date_now).startOf('day').subtract(59,'days');
        var date_end = moment(server_date_now).endOf('day');

        $(pDivId + " .form-control").val( date_start.format('MM/DD/YYYY') + ' - ' + date_end.format('MM/DD/YYYY') );
        $(pDivId).daterangepicker(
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
            $(pDivId + " .form-control").val( start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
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
      get_data_transactions : async function () {
        try{
          transaction_rr_number = $("#text_search_rr_number_" + ObjectSuffix).val();
          transaction_type = $("#text_search_type_" + ObjectSuffix).val();
          transaction_received_by = $("#text_search_received_by_" + ObjectSuffix).val();
          transaction_submitted_by = $("#text_search_submitted_by_" + ObjectSuffix).val();

          var text_date = $('#div_date_created_range_' + ObjectSuffix).data('daterangepicker');
          var date_from =  text_date.startDate.format('MM/DD/YYYY HH:mm:ss');
          var date_to =  text_date.endDate.format('MM/DD/YYYY HH:mm:ss');

          if(date_from==""){
            $("#div_alert_error_" + ObjectSuffix).html("Parameter date from is missing!");
            $("#div_alert_error_" + ObjectSuffix).show();
            $("#text_date_" + ObjectSuffix).focus();
            return;
          }
          if(date_to==""){
            $("#div_alert_error_" + ObjectSuffix).html("Parameter date to is missing!");
            $("#div_alert_error_" + ObjectSuffix).show();
            $("#text_date_" + ObjectSuffix).focus();
            return;
          }
          if( AppUtility.string_to_date(date_from) > AppUtility.string_to_date(date_to) ){
            $("#div_alert_error_" + ObjectSuffix).html("Invalid date range!");
            $("#div_alert_error_" + ObjectSuffix).show();
            $("#text_date_" + ObjectSuffix).focus();
            return;
          }

          if(search_lookup==1){return;}
          search_lookup=1;
          if(xhr && xhr.readystate != 4) {xhr.abort();}
          MainApp.blockUI();
          xhr = $.ajax({
            type: "post",
            url: "{{url('/')}}/audit/archive/transactions", 
            data: {
              _token: CSRF_token,
              rr_number: transaction_rr_number,
              type: transaction_type,
              received_by: transaction_received_by,
              submitted_by: transaction_submitted_by,
              date_from: date_from,
              date_to: date_to
            },
            success:function(response){
              console.log(response);
              search_lookup=0;
              MainApp.unblockUI();
              index_transactions_summary.fill_data_table_transactions(response.data);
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

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal_transaction_details: async function(){
        jQuery("#div_modal_transaction_details_" + ObjectSuffix).modal({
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
  index_transactions_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Transactions Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
