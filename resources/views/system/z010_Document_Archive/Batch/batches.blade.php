<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h6 class="text-dark font-weight-bold my-1 mr-5"> Document Archive </h6>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.batches') }}"> Documents </a>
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
              <span class="text-primary text-uppercase font-weight-bold"> Export Documents </span>
            </li>
            <li class="navi-item">
              <a href="{{ route('z010.export.excel.document_summary') }}" class="navi-link">
                <span class="navi-icon"><i class="fas fa-file-excel icon-lg text-success mr-2"></i></span>
                <span class="navi-text"> Document Report </span>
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
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_batches_{{$ObjectSuffix}}"></table>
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
    let dt_batches;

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

    let f_get_data_api_batches = async function () {
      await pfn_api(`{{ route('z010.batches') }}`).then( async response => {
        console.log(JSON.parse(response.data.data));
        if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
        else page_code.fill_data_table_batches(JSON.parse(response.data.data));
      }).catch( error => { console.log(error); });
    };

    // ----------------------------------------------------- SETTER ---------------
   
    // ----------------------------------------------------- GETTER ---------------

    return{
      init : async function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;

        await page_code.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
    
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
        f_get_data_api_batches();

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_batches = [
          { data: "branch", title: "<b> COMPANY </b>" },
          { data: "branch", title: "<b> BRANCH </b>" },
          { data: "document_date", title: "<b class='text-nowrap'> DATE </b>" },
          { data: "attachments_count", title: "<b> ATTACHMENTS </b>" },
          { data: "locations", title: "<b> LOCATION </b>" },
          { data: "status", title: "<b class='text-nowrap'> STATUS </b>" },
          { data: "updated_at", title: "<b class='text-nowrap'> LAST UPDATE </b>" }
        ];
        let columnDefs_batches = [
          { targets: [0], className: "text-nowrap text-left",
            render: function (data, type, full, meta) {
              return `[${data.company.business_unit.bu_code_alpha}] ${data.company.name}`;
            }
          },
          { targets: [1], className: "text-nowrap text-left col-3",
            render: function (data, type, full, meta) {
              return `[${data.new_bchdept_code}] ${data.name}`;
            }
          },
          { targets: [2], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return moment(data).format('MM-YY'); }
          },
          { targets: [3], className: "text-nowrap col-2",
            render: function (data, type, full, meta) { return `${data} documents`; }
          },
          { targets: [4], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return data[0].name; }
          },
          { targets: [5], className: "text-nowrap col-1" },
          { targets: [6], className: " col-1", searchable: false, orderable: true, visible: false,
            render: function(data, type, full, meta){ return moment(data).format('Y-MM-DD HH:mm'); }
          }
        ];
        dt_batches = await pfn_data_table(`#table_batches_${ObjectSuffix}`, columns_batches, columnDefs_batches, [6, 'desc']);
        dt_batches.columns.adjust().draw();
      },

      fill_data_table_batches: async (pData, clear = true) => {
        if (clear) dt_batches.search('').columns().search('').clear().draw();
        dt_batches.rows.add(pData).draw(true);
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Document summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>