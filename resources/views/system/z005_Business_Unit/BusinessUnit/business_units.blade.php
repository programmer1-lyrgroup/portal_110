<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Business Unit </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/documents"> Summary</a>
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
            <li class="navi-item">
              <a href="#" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store">
                <span class="navi-icon"><i class="flaticon-add text-primary"></i></span>
                <span class="navi-text"> Create New Document </span>
              </a>
            </li>
            <li class="navi-separator my-3"></li>
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Export Documents </span>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="export_excel_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="flaticon-list-1 text-success"></i></span>
                <span class="navi-text"> Export Excel</span>
              </a>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="button_print_report_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="mdi mdi-printer mdi-24px text-info mr-2"></i></span>
                <span class="navi-text"> Print Day-end Report  </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container pb-40">
    <div class="card card-custom card-sticky">
      <div class="card-header pb-3"> BUs </div>
      <div class="card-body pt-5" id="content_business_units_{{$ObjectSuffix}}">

        <ul>
          <li> sadkjfksdj l </li>
          <li> sadkjfksdj l </li>
          <li> sadkjfksdj l </li>
          <li> Title
            <ul>
              <li>kasjdfksdkf</li>
              <li>kasjdfksdkf</li>
              <li>kasjdfksdkf</li>
              <li>kasjdfksdkf</li>
            </ul>
          </li>
        </ul>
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
    let ObjectSuffix, CSRF_token;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    let pfn_api = async function (link, pdata = null) {
      return await axios(`{{url('/')}}/${link}`, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_business_units = async function () {
      return await pfn_api(`z005/business_units`).catch(error => { console.log(error); });
    };

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        page_code.initiate_page();
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++

        // +++++ init select +++++++++++++++++++++++++++++++++++

        // +++++ init tables +++++++++++++++++++++++++++++++++++
          
        // +++++ init modals +++++++++++++++++++++++++++++++++++

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await get_data_api_business_units().then( async response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else {
            $(`#content_business_units_${ObjectSuffix}`).html("");
            let current_text = "<ul>";
            $(response.data.data).each(function( index, value ) {
              current_text = current_text + `<li> BU Name: [${value.new_business_unit_alpha}] ${value.name} </li>`;
              current_text = current_text + `<li> Copanies <ul>`;
              $(value.companies).each(function( index, value ) {
                current_text = current_text + `<li> Company Name [${value.code}] ${value.name} </li>`;
                current_text = current_text + `<li> Branches <ul>`;
                  $(value.branches).each(function( index, value ) {
                    current_text = current_text + `<li> Branches Name [${value.new_bchdept_code}] ${value.name} </li>`;
                  }); 
                current_text = current_text + `</ul></li>`;
              }); 
              current_text = current_text + `</ul> </li>`;
            }); 
            current_text = current_text + "</ul>";

            $(`#content_business_units_${ObjectSuffix}`).append(current_text);
          }
        }).catch(error => { console.log(error); });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
        // +++++ init maxlenght ++++++++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------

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