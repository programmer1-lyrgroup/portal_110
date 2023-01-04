<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center">
      <label class="text-dark h5"><i class="flaticon-customer icon-lg"></i> <mark> Transaction </mark> Summary</label>
    </div>
    <div class="d-flex align-items-center flex-wrap mr-2">
      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          {{ Metronic::getSVG('media/svg/icons/Shopping/Settings.svg','svg-icon-md') }} CREATE TRANSACTION
        </button>
        <div class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/legal/archive/transaction/store/tt001">
            <i class="la la-file-archive icon-lg text-success mr-2"></i> INCOMING
          </button>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/legal/archive/transaction/store/tt001">
            <i class="la la-plus-square-o icon-lg text-primary mr-2"></i> INSERT DOCUMENTS
          </button>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/legal/archive/transaction/store/tt002">
            <i class="la la-file-import icon-lg text-info mr-2"></i> RETURN
          </button>
          <div class="dropdown-divider"></div>
          <button class="dropdown-item" onclick="javascript:MainApp.setPage(this);"
            attr-href="{{url('/')}}/legal/archive/transaction/store/tt003">
            <i class="la la-file-export icon-lg text-warning mr-2"></i> BORROW
          </button>
        </div>
      </div>
    </div>
  </div>        
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_transaction_type_{{$ObjectSuffix}}"> Type of Transaction: </label>
            <select class="form-control" id="input_filter_transaction_type_{{$ObjectSuffix}}">
              <option value="" selected> ALL </option>
              <option value="INCOMING"> INCOMING </option>
              <option value="UNRETURNED"> UNRETURNED </option>
              <option value="OUTGOING"> OUTGOING </option>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_transaction_confirmed_by_{{$ObjectSuffix}}"> Confirmed By: </label>
            <input type="text" placeholder="Name" class="form-control" id="input_filter_transaction_confirmed_by_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_rr_date_div_{{$ObjectSuffix}}"> RR Date (Range): </label>
            <div class="input-group" id="input_filter_rr_date_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_rr_date_from_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_rr_date_to_{{$ObjectSuffix}}" placeholder="To" readonly />
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_created_date_div_{{$ObjectSuffix}}"> Date Created (Range): </label>
            <div class="input-group" id="input_filter_created_date_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_created_date_from_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_created_date_to_{{$ObjectSuffix}}" placeholder="To" readonly />
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body pt-5">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="dt_transactions_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="div_modal_transaction_details_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target text-uppercase" id="text_status_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 100px;"></div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Transaction Info </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="form-group row">
          <div class="col-6">
            <label for="text_confirmed_by_{{$ObjectSuffix}}" id="label_confirmed_by_{{$ObjectSuffix}}"> Encoder Name </label>
            <input type="text" class="form-control" id="text_confirmed_by_{{$ObjectSuffix}}" disabled="disabled">
          </div>
          <div class="col-6">
            <label for="text_transact_date_{{$ObjectSuffix}}"> Transaction Date </label>
            <input type="text" class="form-control" id="text_transact_date_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-6">
            <label for="text_purpose_{{$ObjectSuffix}}"> Purpose </label>
            <input type="text" class="form-control" id="text_purpose_{{$ObjectSuffix}}" disabled="disabled">
          </div>
          <div class="col-6">
            <label for="text_remarks_{{$ObjectSuffix}}"> Remarks </label>
            <input type="text" class="form-control" id="text_remarks_{{$ObjectSuffix}}" disabled="disabled">
          </div>
        </div>
        <hr class="dotted">
        <div class="row">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold"> DOCUMENTS ATTACHED </h3>
            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="width:100%" id="dt_transaction_attached_documents_{{$ObjectSuffix}}">
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var index_transaction_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let xhr;
    let search_lookup = 0;
    let ObjectSuffix;
    let CSRF_token;

    let table_name_transaction_attached_documents;

    let dt_transactions;
    let dt_transaction_attached_documents;

    let get_input_filter_data_transaction = async function () {
      return {
        type: jQuery(`#input_filter_transaction_type_${ObjectSuffix}`).val(),
        confirmed_by: jQuery(`#input_filter_transaction_confirmed_by_${ObjectSuffix}`).val(),
        rr_date_from: moment(jQuery(`#input_filter_rr_date_from_${ObjectSuffix}`).val()),
        rr_date_to: moment(jQuery(`#input_filter_rr_date_to_${ObjectSuffix}`).val()),
        created_date_from: moment(jQuery(`#input_filter_created_date_from_${ObjectSuffix}`).val()),
        created_date_to: moment(jQuery(`#input_filter_created_date_to_${ObjectSuffix}`).val()),
      };
    };
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        
        index_transaction_summary.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_search_" + ObjectSuffix).on('click', function () {
          index_transaction_summary.get_data_transactions().then( response => {
            index_transaction_summary.fill_data_table_transactions(response);
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        index_transaction_summary.init_datepicker_range(`#input_filter_rr_date_from_${ObjectSuffix}`, `#input_filter_rr_date_to_${ObjectSuffix}`, `#input_filter_rr_date_div_${ObjectSuffix}`);
        index_transaction_summary.init_datepicker_range(`#input_filter_created_date_from_${ObjectSuffix}`, `#input_filter_created_date_to_${ObjectSuffix}`, `#input_filter_created_date_div_${ObjectSuffix}`);

        // +++++ init select ++++++++++++++++++++++++++++++++++++
        index_transaction_summary.init_select2("#input_filter_transaction_type_" + ObjectSuffix, "ALL");

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        index_transaction_summary.init_data_table_transactions('#dt_transactions_' + ObjectSuffix).then(() => {
          index_transaction_summary.get_data_transactions().then( response => {
            index_transaction_summary.fill_data_table_transactions(response);
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_transactions : async function($table_name) {
        dt_transactions = $($table_name).DataTable({
          responsive: false,
          Destroy:true,
          paging: true,
          searching: true,
          scrollY: 500,
          scrollX: true,
          pageLength: 50,
          lengthMenu: [[30,50,100,250,500,-1], [30,50,100,250,500,"All"]],
          order: [[0,'asc']],
          columns:[
            { data: "transaction_id", title: "<b class='text-nowrap'> # </b>"},
            { data: "reference_number", title: "<b class='text-nowrap'> RR MUMBER </b>"},
            { data: "reference_date", title: "<b class='text-nowrap'> RR DATE </b>"},
            { data: "received_by", title: "<b class='text-nowrap'> CONFIRMED BY </b>"},
            { data: "purpose", title: "<b class='text-nowrap'> PURPOSE </b>"},
            { data: "groups", title: "<b class='text-nowrap'> FOLDER/S </b>"},
            { data: "type", title: "<b class='text-nowrap'> TYPE </b>"},
            { data: "lastupdate", title: "<b class='text-nowrap'> LASTUPDATE </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, searchable: false,
              render: function (data, type, row, meta) {
                return meta.row + 1;
              }
            },
            { targets: [1], width: 80 },
            { targets: [2], width: 80,
              render: function (data, type, row, meta) { return moment(data).format('Y-MM-DD'); }
            },
            { targets: [3], width: 200 },
            { targets: [4], className: "text-nowrap" },
            { targets: [5],
              render : function (data, type, row, meta) {
                let li = '';
                jQuery.each( data, function( key, value ) { li += `<li class="text-hover-danger">${value.name} - ${value.seller}</li>`; });
                return `<ul class="text-left list-unstyled"> ${li} </ul>`;
              }
            },
            { targets: [6], width: 80,
              render: function (data, type, row, meta) {
                let status_color = ((data==='INCOMING')? 'success':((data==='return')? 'info':((data==='borrow') ? 'warning' : 'danger' )));
                return `<span class="label label-lg label-light-${status_color} label-inline">
                          ${(jQuery.inArray(data,['','PENDING','ACTIVE','EXPIRED','DEACTIVATED']) ? data : 'ERROR')}
                        </span>`;
              }
            },
            { targets: [7], width: 80,
              render: function (data, type, row, meta) {
                return moment(data).format('Y-MM-DD');
              }
            }
          ] 
        });
        dt_transactions.columns.adjust().draw();
      },

      fill_data_table_transactions: async function(pData) {
        dt_transactions.search('').columns().search('').clear().draw();
        dt_transactions.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- DATES ----------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_datepicker_range : function (pFrom, pTo, pDateRange) {
        let maxDate = moment().endOf('day');
        let start = moment().subtract(59, 'days');
        let end = maxDate;

        $(pFrom).val( start.format('MM/DD/YYYY'));
        $(pTo).val( end.format('MM/DD/YYYY'));
        $(pDateRange).daterangepicker({
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), maxDate],
            'Last 30 Days': [moment().subtract(29, 'days'), maxDate],
            'Last 3 Months':[moment().subtract(59, 'days'), maxDate],
            'This Month': [moment().startOf('month'), maxDate],
            'This Year': [moment().startOf('year'), maxDate],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
          },
          showDropdowns: true,
          linkedCalendars: false, 
          buttonClasses: 'btn',
          applyClass: 'btn-primary',
          cancelClass: 'btn-secondary',
          alwaysShowCalendars: false,
          startDate: start,
          endDate: end,
          maxDate: maxDate
        }, function(start, end, label) {
          $(pFrom).val(start.format('MM/DD/YYYY'));
          $(pTo).val(end.format('MM/DD/YYYY'));
        });
      },

      // -------------------------------------------------------------------------------------
      // -- SELECT ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_select2 : async function (pSelectId, pPlaceHolder = null) {
        jQuery(pSelectId).select2({
          placeholder: pPlaceHolder,
          allowClear: true,
          width: '100%'
        });
      },

      // -------------------------------------------------------------------------------------
      // -- SELECT ------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_transactions : async function () {
        let data = [], input_filter = await get_input_filter_data_transaction();
        await axios('{{url('/')}}/legal/archive/transactions', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          },
          data: JSON.stringify({
            type: input_filter.type,
            confirmed_by: input_filter.confirmed_by,
            rr_date_from: input_filter.rr_date_from,
            rr_date_to: input_filter.rr_date_to,
            created_from: input_filter.created_date_from,
            created_to: input_filter.created_date_to
          })
        }).then(response => {
          console.log(response.data.data);
          data = response.data.data;
        }).catch(error => { console.log(error); });
        return data;
      }
    };
  }();
</script>

<script type="text/javascript">
  index_transaction_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Transaction Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>