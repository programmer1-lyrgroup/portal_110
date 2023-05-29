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
      <a href="javascript:;" class="btn btn-light-success font-weight-bolder btn-sm mr-lg-5 border border-success" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.transaction.store') }}"> Create New Transaction </a>
    </div>  
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header pb-3">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_reference_number_{{$ObjectSuffix}}"> REFERENCE NUMBER: </label>
            <input type="text" class="form-control" id="input_filter_reference_number_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_subject_{{$ObjectSuffix}}"> SUBJECT: </label>
            <input type="text" class="form-control" id="input_filter_subject_{{$ObjectSuffix}}" maxlength="60">
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_visibility_{{$ObjectSuffix}}"> VISIBILITY: </label>
            <select class="form-control" id="input_filter_visibility_{{$ObjectSuffix}}">
              <option value=""> ALL </option>
              <option value="PUBLIC"> PUBLIC </option>
              <option value="PRIVATE"> PRIVATE </option>
            </select>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_bussiness_unit_{{$ObjectSuffix}}"> BUSSINESS UNIT: </label>
            <select name="input_filter_bussiness_unit_{{$ObjectSuffix}}" class="form-control" id="input_filter_bussiness_unit_{{$ObjectSuffix}}">
              <option value="" disabled selected> ALL </option>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_memo_date_from_{{$ObjectSuffix}}"> MEMO DATE: </label>
            <div class="input-group" id="input_filter_memo_date_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_memo_date_from_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_memo_date_to_{{$ObjectSuffix}}" placeholder="To" readonly />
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

    // ----------------------------------------------------- API ---------------
    let pfn_api = async function (link, pdata = null) {
      return await axios(`${link}`, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let f_get_data_api_transactions = async function () {
      await pfn_api(`{{ route('z010.transactions') }}`).then( async response => {
        if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
        else page_code.fill_data_table_transactions(JSON.parse(response.data.data));
      }).catch( error => { console.log(error); });
    };

    let f_create_data_api_job_order = async function () {
      await pfn_api(`{{ route('z013.job_order.store') }}`, {
        number: 'sample',
        purchase_order_number: 'sample',
        date: 'sample',
        due_date: 'sample',
        item_quantity: 'sample',
        completed: 'sample',
        completed_at: 'sample',
        requested_by: 'sample',
        requested_at: 'sample',
        approved_by: 'sample',
        approved_at: 'sample'
      }).then( async response => {
        if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
        else console.log(response);
      }).catch( error => { console.log(error); });
    };

    // ----------------------------------------------------- SETTER ---------------
   
    // ----------------------------------------------------- GETTER ---------------

    return{
      init : async function(pObjectSuffix){
        ObjectSuffix = pObjectSuffix;

        await page_code.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_search_job_order_${ObjectSuffix}`).click( e => {
          e.preventDefault();
        });

        $(`#table_transactions_${ObjectSuffix} tbody`).on('click',"button#button_transaction_print", async function(e){
          await pfn_api(`{{ route('z010.transaction.receipt', ['id' => ':id']) }}`.replace(':id', dt_transactions.row( $(this).parents('tr')[0] ).data().id)).then( async response => {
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
        // +++++ init select +++++++++++++++++++++++++++++++++++
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        // +++++ Set Default value +++++++++++++++++++++++++++++
        f_get_data_api_transactions();

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_transactions = [
          { data: "reference_number", title: "<b> ARR NUMBER </b>"},
          { data: "reference_date", title: "<b> ARR DATE </b>"},
          { data: "received_by", title: "<b class='text-nowrap'> RECEIVED BY </b>" },
          { data: "submitted_by", title: "<b class='text-nowrap'> SUBMITTED BY </b>" },
          { data: "updated_at", title: "<b> LAST UPDATE </b>"},
          { data: "id", title: "<b> ID </b>"}
        ];
        let columnDefs_transactions = [
          { targets: [0], className: "text-nowrap" },
          { targets: [1], className: "text-nowrap" },
          { targets: [2], className: "text-nowrap" },
          { targets: [3], className: "text-nowrap" },
          { targets: [4], searchable: false, orderable: true,
            render: function(data, type, full, meta){ return moment(data).format('Y-MM-DD HH:mm'); }
          },
          { targets: [5], className: "text-nowrap",
            render: function(data, type, full, meta) {
              return `<button class="btn btn-light-primary btn-icon" id="button_transaction_print" title='Show folder'> <i class="la la-file-text-o"></i> </button>`;
            }
          },
        ];
        dt_transactions = await pfn_data_table(`#table_transactions_${ObjectSuffix}`, columns_transactions, columnDefs_transactions, [4,'desc']);
        dt_transactions.columns.adjust().draw();
      },

      fill_data_table_transactions: async (pData, clear = true) => {
        if (clear) dt_transactions.search('').columns().search('').clear().draw();
        dt_transactions.rows.add(pData).draw(true);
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

              <!-- return `
              <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                <button class="btn btn-light-primary btn-icon" id="button_transaction_print" title='Show folder'> <i class="la la-file-text-o"></i> </button>
              </div>
              return `<a href="{{ route('z010.transaction.receipt', ['id' => ':id']) }}" target="_blank"> ${data} </a>`.replace(':id', data);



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


              `; -->