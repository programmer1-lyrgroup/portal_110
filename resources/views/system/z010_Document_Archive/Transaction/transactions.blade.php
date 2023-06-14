<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h6 class="text-dark font-weight-bold my-1 mr-5"> Document Archive </h6>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.transactions') }}"> Transactions </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="#" class="btn btn-light-success font-weight-bolder btn-sm mr-lg-5 border border-success" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right pb-2">
          <ul class="navi navi-hover py-3">
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Trasaction </span>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.transaction.store') }}">
                <span class="navi-icon"><i class="fas fas fa-file-medical icon-lg text-primary mr-2"></i></span>
                <span class="navi-text"> New Transaction </span>
              </a>
            </li>
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Export Report </span>
            </li>
            <li class="navi-item">
              <a href="{{ route('z010.export.excel.transaction_summary') }}" class="navi-link">
                <span class="navi-icon"><i class="fas fa-file-excel icon-lg text-success mr-2"></i></span>
                <span class="navi-text"> Trasaction Summary </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header pb-3">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_reference_number_{{$ObjectSuffix}}"> Reference Number: </label>
            <input type="text" class="form-control" id="input_filter_reference_number_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_reference_date_start_{{$ObjectSuffix}}"> Reference Date: </label>
            <div class="input-group" id="input_filter_reference_date_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_reference_date_start_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_reference_date_end_{{$ObjectSuffix}}" placeholder="To" readonly />
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="form-control btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body pt-5">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_transactions_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Modal Transaction Detials -->
<div class="modal fade" id="div_modal_transaction_details_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body ribbon ribbon-top ribbon-ver" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="ribbon-target text-uppercase" id="text_detail_type_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 100px;"></div>
        <div class="row my-5">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold"> TRANSACTION DETAILS </h3>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-6">
            <label for="text_detail_reference_number_{{$ObjectSuffix}}"> Reference Number </label>
            <input type="text" class="form-control" id="text_detail_reference_number_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label for="text_detail_submitted_by_{{$ObjectSuffix}}"> Submitted By </label>
            <input type="text" class="form-control" id="text_detail_submitted_by_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-6">
            <label for="text_detail_reference_date_{{$ObjectSuffix}}"> Reference Date </label>
            <input type="text" class="form-control" id="text_detail_reference_date_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label for="text_detail_received_by_{{$ObjectSuffix}}"> Received By </label>
            <input type="text" class="form-control" id="text_detail_received_by_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-12">
            <label for="text_details_remarks_{{$ObjectSuffix}}"> Remarks </label>
            <input type="text" class="form-control" id="text_details_remarks_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="separator separator-dashed separator-border-2 separator-info my-5"></div>
        <div class="row my-5">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold"> DOCUMENT DETAILS </h3>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-12">
            <label for="text_detail_dococument_name_{{$ObjectSuffix}}"> Document Name </label>
            <input type="text" class="form-control" id="text_detail_dococument_name_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-12">
            <label for="text_detail_dococument_type_{{$ObjectSuffix}}"> Document Type </label>
            <input type="text" class="form-control" id="text_detail_dococument_type_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-6">
            <label for="text_detail_dococument_date_{{$ObjectSuffix}}"> Document Date </label>
            <input type="text" class="form-control" id="text_detail_dococument_date_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label for="text_detail_location_{{$ObjectSuffix}}"> Location </label>
            <input type="text" class="form-control" id="text_detail_location_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-12">
            <label for="text_detail_document_stored_code_{{$ObjectSuffix}}"> Stored Code </label>
            <input type="text" class="form-control" id="text_detail_document_stored_code_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-2">
          <div class="col-12">
            <label> Attachments </label>
            <div class="border pt-5" id="text_detail_document_attachments_{{$ObjectSuffix}}"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-info font-weight-bold" id="button_print_transaction_details_{{$ObjectSuffix}}"><i class="fas fa-print"></i> Print </button>
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var page_code = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let dt_transactions;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    let pfn_data_table = async (table_name, columns, columnDefs, order_by = [0,'asc']) => {
      return $(table_name).DataTable({
        responsive: false,
        Destroy:true,
        paging: false,
        searching: false,
        scrollX: true,
        pageLength: 50,
        lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
        columns: columns,
        columnDefs: columnDefs,
        order: [order_by]
      });
    };

    let init_range_datepicker = async (data = []) => {
      $(data).each((index, value) => {
        let maxDate = moment();
        let start = moment().subtract(7, 'day');
        let end = maxDate;

        $(value.start_date).val( start.format('MM-DD-YYYY'));
        $(value.end_date).val( end.format('MM-DD-YYYY'));
        $(value.div_date).daterangepicker({
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), maxDate],
            'Last 30 Days': [moment().subtract(29, 'days'), maxDate],
            'Last 3 Months':[moment().subtract(3, 'months'), maxDate],
            'Last 6 Months':[moment().subtract(6, 'months'), maxDate],
            'Last 1 Year':[moment().subtract(1, 'year'), maxDate],
            'This Month': [moment().startOf('month'), maxDate],
            'This Year': [moment().startOf('year'), maxDate],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
          },
          showDropdowns: true,
          linkedCalendars: false, 
          cancelClass: 'btn-secondary',
          alwaysShowCalendars: true,
          startDate: start,
          endDate: end,
          maxDate: maxDate
        }, function(start, end, label) {
          $(value.start_date).val(start.format('MM-DD-YYYY'));
          $(value.end_date).val(end.format('MM-DD-YYYY'));
        });
      });
    };

    // ----------------------------------------------------- API ---------------
    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let f_get_data_api_transactions = async function () {
      await pfn_api(`{{ route('z010.transactions') }}`, {
        reference_number: $(`#input_filter_reference_number_${ObjectSuffix}`).val(),
        date_start: moment($(`#input_filter_reference_date_start_${ObjectSuffix}`).val()).format('YYYY-MM-DD'),
        date_end: moment($(`#input_filter_reference_date_end_${ObjectSuffix}`).val()).format('YYYY-MM-DD')
      }).then( async response => {
        if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
        else page_code.fill_data_table_transactions(JSON.parse(response.data.data));
      }).catch( error => { console.log(error); });
    };

    // ----------------------------------------------------- SETTER ---------------
   
    // ----------------------------------------------------- GETTER ---------------

    return{
      init : async function(pObjectSuffix){
        ObjectSuffix = pObjectSuffix;

        await page_code.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_search_${ObjectSuffix}`).click( async e => { await f_get_data_api_transactions(); });

        $(`#button_print_transaction_details_${ObjectSuffix}`).on('click', async function(e){
          await pfn_api(`{{ route('z010.transaction.receipt', ['id' => ':id']) }}`.replace(':id', $(this).attr('transaction_id'))).then( async response => {
            if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
            else AppUtility.open_window(JSON.parse(response.data.data),'emp',"{{ csrf_token() }}");
          }).catch( error => { console.log(error); });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        await init_range_datepicker([
          { start_date: `#input_filter_reference_date_start_${ObjectSuffix}`, end_date: `#input_filter_reference_date_end_${ObjectSuffix}`, div_date: `#input_filter_reference_date_div_${ObjectSuffix}` }
        ]);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();

        // +++++ init modals +++++++++++++++++++++++++++++++++++
        await page_code.init_modal_transaction_details();

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await f_get_data_api_transactions();

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_transactions = [
          { data: "reference_number", title: "<b> REFERENCE NUMBER </b>"},
          { data: "reference_date", title: "<b> REFERENCE DATE </b>"},
          { data: "remarks", title: "<b> REMARKS </b>"},
          { data: "received_by", title: "<b class='text-nowrap'> RECEIVED BY </b>" },
          { data: "submitted_by", title: "<b class='text-nowrap'> SUBMITTED BY </b>" }
        ];
        let columnDefs_transactions = [
          { targets: [0], className: "text-nowrap",
            render: function (data, type, full, meta) { return `<button class="btn btn-link-primary font-weight-bold" id="button_show_transaction_details"> ${data} </button>`; }
          },
          { targets: [1], className: "text-nowrap", 
            render: function (data, type, full, meta) { return moment(data).format('Y-MM-DD'); }
          },
          { targets: [2], className: "text-nowrap", searchable: false, orderable: false },
          { targets: [3], className: "text-nowrap" },
          { targets: [4], className: "text-nowrap" }
        ];
        dt_transactions = await pfn_data_table(`#table_transactions_${ObjectSuffix}`, columns_transactions, columnDefs_transactions, [1,'desc']);
        dt_transactions.columns.adjust().draw();
        page_code.action_data_table_transactions();
      },

      fill_data_table_transactions: async (pData, clear = true) => {
        if (clear) dt_transactions.search('').columns().search('').clear().draw();
        dt_transactions.rows.add(pData).draw(true);
      },

      action_data_table_transactions: async () => {
        $(`#table_transactions_${ObjectSuffix} tbody`).on('click',"button#button_show_transaction_details", async function(e) {
          await pfn_api(`{{ route('z010.transaction.show', ['id' => ':id']) }}`.replace(':id', dt_transactions.row( $(this).parents('tr')[0] ).data().id)).then( async response => {
            if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
            else {
              let transaction = JSON.parse(response.data.data);
              console.log(JSON.parse(response.data.data));
              $(`#text_detail_type_${ObjectSuffix}`).text(transaction.type);
              $(`#text_detail_reference_number_${ObjectSuffix}`).val(transaction.reference_number);
              $(`#text_detail_reference_date_${ObjectSuffix}`).val(moment(transaction.reference_date).format('MMMM DD, Y'));
              $(`#text_detail_submitted_by_${ObjectSuffix}`).val(transaction.submitted_by);
              $(`#text_detail_received_by_${ObjectSuffix}`).val(transaction.received_by);
              $(`#text_details_remarks_${ObjectSuffix}`).val(transaction.remarks);
              $(`#text_detail_location_${ObjectSuffix}`).val(transaction.location);
              $(`#text_detail_dococument_name_${ObjectSuffix}`).val(transaction.batch.name);
              $(`#text_detail_dococument_type_${ObjectSuffix}`).val(transaction.batch.document_type);
              $(`#text_detail_dococument_date_${ObjectSuffix}`).val(moment(transaction.batch.document_date).format('MMMM Y'));
              let stored_code = `[${transaction.batch.branch.new_bchdept_code}] ${transaction.batch.branch.name} = [${transaction.batch.branch.company.business_unit.bu_code_alpha}] ${transaction.batch.branch.company.name}`;
              $(`#text_detail_document_stored_code_${ObjectSuffix}`).val(stored_code);
              
              $(`#text_detail_document_attachments_${ObjectSuffix}`).html("");
              let text_attachments = '<ul>';
              $(transaction.batch.attachments).each( async (index, value) => { text_attachments = text_attachments + `<li> ${value.description} </li>` });
              $(`#text_detail_document_attachments_${ObjectSuffix}`).append(`${text_attachments} </ul>`);
    
              $(`#button_print_transaction_details_${ObjectSuffix}`).attr("transaction_id", transaction.id);

              $(`#div_modal_transaction_details_${ObjectSuffix}`).modal('toggle');
            }
          }).catch( error => { console.log(error); });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal_transaction_details: async function(){
        jQuery(`#div_modal_transaction_details_${ObjectSuffix}`).modal({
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
  page_code.init("{{$ObjectSuffix}}");
  try{
    document.title = "{{ config('app.project_name') }} | Job Order summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
