<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h6 class="text-dark font-weight-bold my-1 mr-5"> Document Archive </h6>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{ route('z010.tools') }}"> Tools </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-11 col-xxl-9">
        <div class="card card-custom">
          <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
            <h3 class="card-title"> List of Business Units </h3>
          </div>
          <div class="card-body">
            <table class="table table-bordered table-head-custom table-checkable table-hover table-sm dataTable dtr-inline" style="width:100%" id="table_business_units_{{$ObjectSuffix}}"></table>
          </div>
        </div>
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
    let CSRF_token;

    let dt_business_units;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init : async function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        await page_code.initiate_page();
        
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        // +++++ init select +++++++++++++++++++++++++++++++++++
        await page_code.init_select2(`#input_bussiness_unit_${ObjectSuffix}`, "ALL");

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_table_business_units().then( () => {
          page_code.get_business_units().then( response => {
            console.log(response);
            page_code.fill_data_table_business_units(response.data.data);
          });
        });

        // +++++ init modals +++++++++++++++++++++++++++++++++++
        // +++++ Set Default value +++++++++++++++++++++++++++++
        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++

      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_business_units : async function() {
        let table_name = `#table_business_units_${ObjectSuffix}`;
        dt_business_units = $(table_name).DataTable({
          responsive: false,
          Destroy:true,
          paging: false,
          searching: false,
          scrollY: 500,
          scrollX: true,
          pageLength: 50,
          lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
          order: [[0,'asc']],
          columns:[
            { data: "id", title: "<b> # </b>"},
            { data: "name", title: "<b> NAME </b>"},
            { data: "bu_code_alpha", title: "<b> STORED CODE </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, className: "align-baseline", searchable: false, render: function (data, type, row, meta) { return meta.row + 1; }},
            { targets: [1], className: "text-nowrap align-baseline",
              render: function (data, type, row, meta) {
                return `
                  <button type="button" class="btn btn-link-primary font-weight-bold"
                    onclick="javascript:MainApp.setPage(this);" 
                    attr-href="{{ route('z005.z010.document_attachments', ['bu_id' => ':bu_id']) }}"
                    title="Click to show details">
                    ${data}
                  </button>`.replace(':bu_id', row.id);
              }
            },
            { targets: [2], width: 90, className: "text-nowrap align-baseline" }
          ]
        });
        dt_business_units.columns.adjust().draw();
      },

      fill_data_table_business_units : async function(pData) {
        dt_business_units.search('').columns().search('').clear().draw();
        dt_business_units.rows.add(pData).draw(true);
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

      get_business_units : async function () {
        return await axios(`{{ route('z005.business_units') }}`, {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Groups Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>





