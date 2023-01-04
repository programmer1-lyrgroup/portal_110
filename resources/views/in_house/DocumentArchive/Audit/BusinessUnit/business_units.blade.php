<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap"> 
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Legal Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class="text-muted" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/external/business_units"> Folders </a>
          </li>
          <li class="breadcrumb-item">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/external/business_units"> Summary </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="#" class="btn btn-light-primary font-weight-bolder btn-sm mr-lg-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
          <ul class="navi navi-hover py-5">
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> FOLDER ACTIONS </span>
            </li>
            <li class="navi-item">
              <a href="#" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/transaction/store/tt001">
                <span class="navi-icon"><i class="flaticon-folder-4 text-success"></i></span>
                <span class="navi-text"> Create New Folder </span>
              </a>
            </li>
            <li class="navi-item">
              <a href="#" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/transaction/store/tt003">
                <span class="navi-icon"><i class="flaticon-folder-3 text-warning"></i></span>
                <span class="navi-text"> Borrow Folder </span>
              </a>
            </li>
            <li class="navi-item">
              <a href="#" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/transaction/store/tt002">
                <span class="navi-icon"><i class="flaticon-folder-2 text-primary"></i></span>
                <span class="navi-text"> Return Folder </span>
              </a>
            </li>
            <li class="navi-separator my-3"></li>
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Export Documents </span>
            </li>
            <li class="navi-item">
              <a href="#" class="navi-link">
                <span class="navi-icon"><i class="mdi mdi-microsoft-excel mdi-24px text-success"></i></span>
                <span class="navi-text"> Export Excel</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>        
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container">
    <div class="row d-flex justify-content-center">
      <div class="col-lg-9 col-md-11 col-sm-12">
        <div class="card card-custom card-sticky">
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
  var business_unit_setting = function(){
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

        await business_unit_setting.initiate_page();
        
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        // +++++ init select +++++++++++++++++++++++++++++++++++
        await business_unit_setting.init_select2(`#input_bussiness_unit_${ObjectSuffix}`, "ALL");

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await business_unit_setting.init_data_table_business_units().then( () => {
          business_unit_setting.get_business_units().then( response => {
            business_unit_setting.fill_data_table_business_units(response);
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
            { data: "bu_code", title: "<b> # </b>"},
            { data: "business_unit", title: "<b> NAME </b>"},
            { data: "bu_code_alpha", title: "<b> STORED CODE </b>"},
            { data: "doctypes", title: "<b> DOCUMENT ATTACHED </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, className: "align-baseline", searchable: false, render: function (data, type, row, meta) { return meta.row + 1; }},
            { targets: [1], className: "text-nowrap align-baseline",
              render: function (data, type, row, meta) {
                return `
                  <button type="button" class="btn btn-link-primary font-weight-bold"
                    onclick="javascript:MainApp.setPage(this);" 
                    attr-href="{{url('/')}}/audit/archive/external/business_unit/show/${row.bu_code}"
                    title="Click to show details">
                    ${data}
                  </button>`;
              }
            },
            { targets: [2], width: 90, className: "text-nowrap align-baseline" },
            { targets: [3], width: 1, className: "text-nowrap align-baseline",
              render: function (data, row, type, meta) {
                return data.length;
              }
            }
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
        let data = [];
        await axios('{{url('/')}}/audit/archive/external/business_units', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
          }
        }).then(response => {
          $.each(response.data.data, function( index, value ) { data.push(value); });
        }).catch(error => { console.log(error); });
        return data;
      }
    };
  }();
</script>

<script type="text/javascript">
  business_unit_setting.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Groups Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>