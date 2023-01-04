<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Manufacturing </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/mf/manufacturing/parts_catalogues"> Parts Catalogue </a>
          </li>
          <li class="breadcrumb-item text-primary">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/mf/manufacturing/parts_catalogue/show/{{$catalogue_id}}"> Details </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="javascript:;"
            class="btn btn-light-primary font-weight-bolder btn-sm mr-lg-5"
            id="button_header_actions_{{$ObjectSuffix}}"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
          <!--begin::Navigation-->
          <ul class="navi navi-hover py-5">
            <li class="navi-item" id="button_header_update_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/headOffice/archive/transaction/store/{{$catalogue_id}}">
                <span class="navi-icon"><i class="flaticon-edit-1 text-primary"></i></span>
                <span class="navi-text"> Update </span>
              </a>
            </li>
            <li class="navi-item" id="button_header_deactivate_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" id="button_deactivate_form_modal_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="flaticon-close text-danger"></i></span>
                <span class="navi-text"> Deactivate </span>
              </a>
            </li>
            <li class="navi-separator my-3" id="button_header_print_separation_{{$ObjectSuffix}}"></li>
            <li class="navi-item" id="button_header_print_{{$ObjectSuffix}}">
              <a href="javascript:;" class="navi-link" >
                <span class="navi-icon"><i class="flaticon2-print text-info"></i></span>
                <span class="navi-text"> Print </span>
              </a>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="button_print_{{$ObjectSuffix}}">
                <span class="navi-icon"><i class="mdi mdi-printer mdi-24px text-info mr-2"></i></span>
                <span class="navi-text"> Print </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="d-flex flex-column-fluid mb-2">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-12">
        <div class="card card-custom">
          <div class="card-body pt-4">
            <div class="d-flex flex-column flex-center">
              <div class="bgi-no-repeat bgi-size-cover rounded min-h-180px w-100" style="background-image: url(assets/media/stock-600x400/img-70.jpg)"></div>
              <p class="card-title font-weight-bolder text-dark-75 text-hover-primary font-size-h4 m-0 pt-7 pb-1" id="dis_product_name_{{$ObjectSuffix}}"></p>
              <div class="font-weight-bold text-dark-50 font-size-sm pb-7" id="dis_product_class_{{$ObjectSuffix}}"></div>
            </div>
            <div class="py-7">
              <div class="form-group row my-1">
                <label class="col-5 col-form-label"> Overall Cost: </label>
                <div class="col-7">
                  <span class="form-control-plaintext font-weight-bolder" id="dis_product_overall_cost_{{$ObjectSuffix}}"></span>
                </div>
              </div>
              <div class="form-group row my-1">
                <label class="col-5 col-form-label"> Wood Type:</label>
                <div class="col-7">
                  <span class="form-control-plaintext font-weight-bolder" id="dis_product_wood_type_{{$ObjectSuffix}}"></span>
                </div>
              </div>
              <div class="form-group row my-1">
                <label class="col-5 col-form-label"> Wood Piece: </label>
                <div class="col-7">
                  <span class="form-control-plaintext font-weight-bolder" id="dis_product_wood_piece_{{$ObjectSuffix}}"></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-9 col-12">
        <div class="row">
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header">
                <div class="card-title">
                  <h3 class="card-label font-weight-bolder text-dark"> I. MACHINING WOOD PARTS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="machining_wood_parts_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> I-A. MACHINING RAW MATERIALS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="machining_raw_materials_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> II. ASSEMBLY PARTS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="assembly_parts_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> II-A. ASSEMBLY RAW MATERIALS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="assemble_raw_materials_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> III. FINISHING PARTS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="finishing_parts_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> III-A. FINISHING RAW MATERIALS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="finishing_raw_materials_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> IV. ACCESSORIES PARTS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="accessoried_parts_{{$ObjectSuffix}}"></table>
              </div>
            </div>
          </div>
          <div class="col-12 mb-5">
            <div class="card card-custom">
              <div class="card-header py-3">
                <div class="card-title align-items-start flex-column">
                  <h3 class="card-label font-weight-bolder text-dark"> IV-A. ACCESSORIES RAW MATERIALS </h3>
                </div>
                <div class="card-toolbar">
                  <button class="btn btn-light-success btn-sm mr-2"> Create </button>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="accessories_raw_materials_{{$ObjectSuffix}}"></table>
              </div>
            </div>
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
    let ObjectSuffix, CSRF_token, data_catalogue_id;

    let dt_machining_wood_parts, dt_assembly_parts, dt_finishing_parts, dt_accessories_parts;
    let dt_machining_raw_materials, dt_assembly_raw_materials, dt_finishing_raw_materials, dt_accessories_raw_materials;

    let f_data_table = async function (table_name, columns, columnDefs) {
      return $(table_name).DataTable({
        responsive: false,
        Destroy:true,
        paging: false,
        searching: false,
        scrollX: true,
        pageLength: 50,
        lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
        order: [[0,'asc']],
        columns: columns,
        columnDefs: columnDefs,
      });
    };

    let f_api = async function (pdata = null) {
      return await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init : async function(pObjectSuffix,pCSRF_token,pCatalogue_id){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        data_catalogue_id = pCatalogue_id
        
        await page_code.initiate_page();
        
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
        await page_code.api_get_catalogue_details(data_catalogue_id).then( async response => {
          let catalogue = response.data.data.GQL_MFG_Parts_Get;
          if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          else {
            $(`#dis_product_name_${ObjectSuffix}`).text(catalogue.product_name);
            $(`#dis_product_class_${ObjectSuffix}`).text(catalogue.product_class);
            $(`#dis_product_overall_cost_${ObjectSuffix}`).text('temporary null');
            $(`#dis_product_wood_type_${ObjectSuffix}`).text(catalogue.wood_type);
            $(`#dis_product_wood_piece_${ObjectSuffix}`).text(catalogue.wood_piece_qty);

            page_code.fill_data_table_machining_wood_parts(catalogue.parts_i_json);
            page_code.fill_data_table_machining_raw_materials(catalogue.parts_ia_json);
              console.log(catalogue.parts_ia_json);

            await page_code.api_create_catalogue_detail(data_catalogue_id, catalogue.parts_ia_json).then( response => {
              console.log(response);
            });
           
            page_code.fill_data_table_assembly_parts(catalogue.parts_ii_json);
            page_code.fill_data_table_assembly_raw_materials(catalogue.parts_iia_json);
            page_code.fill_data_table_finishing_parts(catalogue.parts_iii_json);
            page_code.fill_data_table_finishing_raw_materials(catalogue.parts_iiia_json);
            page_code.fill_data_table_accessories_parts(catalogue.parts_iv_json);
            page_code.fill_data_table_accessories_raw_materials(catalogue.parts_iva_json);
          }
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },
      
      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns = {
          no_raws: [
            { data: "sqno", title: "<b> NO. </b>"},
            { data: "item_sku", title: "<b class='text-nowrap'> SKU </b>"},
            { data: "item_desc", title: "<b> DESCRIPTION </b>"},
            { data: "size", title: '<b> SIZE </b>'},
            { data: "unit", title: "<b> UNIT </b>"},
            { data: "price", title: "<b> PRICE </b>"},
            { data: "qty", title: "<b class='text-nowrap'> QTY </b>"},
            { data: "total_size", title: "<b class='text-nowrap'> TOTAL SIZE </b>"},
            { data: "total_amount", title: "<b class='text-nowrap'> TOTAL AMOUNT </b>"}
          ],
          raws: [
            { data: "sqno", title: "<b> NO. </b>" },
            { data: "item_sku", title: "<b class='text-nowrap'> SKU </b>" },
            { data: "item_desc", title: "<b> DESCRIPTION </b>" },
            { data: "qty", title: '<b> QUANTITY </b>' },
            { data: "unit", title: "<b> UNIT </b>" },
            { data: "price", title: "<b> PRICE </b>" },
            { data: "total_amount", title: "<b class='text-nowrap'> TATAL AMOUNT </b>" },
            { data: "location", title: "<b class='text-nowrap'> LOCATION </b>" },
            { data: "group", title: "<b class='text-nowrap'> GROUP </b>" },
          ]
        };
        let columnDefs = [
            { targets: [0], width: 1 },
            { targets: [1], width: 100 },
            { targets: [2], width: 50, className: "text-nowrap" },
            { targets: [3], width: 5, className: "text-nowrap" },
            { targets: [4], className: "text-nowrap" },
            { targets: [5], className: "text-nowrap" },
            { targets: [6], width: 100 },
            { targets: [7], className: "text-nowrap" },
            { targets: [8], className: "text-nowrap" }
          ];

        dt_machining_wood_parts = await f_data_table(`#machining_wood_parts_${ObjectSuffix}`, columns.no_raws, columnDefs);
        dt_machining_wood_parts.columns.adjust().draw();

        dt_machining_raw_materials = await f_data_table(`#machining_raw_materials_${ObjectSuffix}`, columns.raws, columnDefs);
        dt_machining_raw_materials.columns.adjust().draw();

        dt_assembly_parts = await f_data_table(`#assembly_parts_${ObjectSuffix}`, columns.no_raws, columnDefs);
        dt_assembly_parts.columns.adjust().draw();

        dt_assembly_raw_materials = await f_data_table(`#assemble_raw_materials_${ObjectSuffix}`, columns.raws, columnDefs);
        dt_assembly_raw_materials.columns.adjust().draw();

        dt_finishing_parts = await f_data_table(`#finishing_parts_${ObjectSuffix}`, columns.no_raws, columnDefs);
        dt_finishing_parts.columns.adjust().draw();

        dt_finishing_raw_materials = await f_data_table(`#finishing_raw_materials_${ObjectSuffix}`, columns.raws, columnDefs);
        dt_finishing_raw_materials.columns.adjust().draw();

        dt_accessories_parts = await f_data_table(`#accessoried_parts_${ObjectSuffix}`, columns.no_raws, columnDefs);
        dt_accessories_parts.columns.adjust().draw();

        dt_accessories_raw_materials = await f_data_table(`#accessories_raw_materials_${ObjectSuffix}`, columns.raws, columnDefs);
        dt_accessories_raw_materials.columns.adjust().draw();
      },

      fill_data_table_machining_wood_parts : async function(pData) {
        dt_machining_wood_parts.search('').columns().search('').clear().draw();
        dt_machining_wood_parts.rows.add(pData).draw(true);
      },

      fill_data_table_machining_raw_materials : async function(pData) {
        dt_machining_raw_materials.search('').columns().search('').clear().draw();
        dt_machining_raw_materials.rows.add(pData).draw(true);
      },

      fill_data_table_assembly_parts : async function(pData) {
        dt_assembly_parts.search('').columns().search('').clear().draw();
        dt_assembly_parts.rows.add(pData).draw(true);
      },

      fill_data_table_assembly_raw_materials : async function(pData) {
        dt_assembly_raw_materials.search('').columns().search('').clear().draw();
        dt_assembly_raw_materials.rows.add(pData).draw(true);
      },

      fill_data_table_finishing_parts : async function(pData) {
        dt_finishing_parts.search('').columns().search('').clear().draw();
        dt_finishing_parts.rows.add(pData).draw(true);
      },

      fill_data_table_finishing_raw_materials : async function(pData) {
        dt_finishing_raw_materials.search('').columns().search('').clear().draw();
        dt_finishing_raw_materials.rows.add(pData).draw(true);
      },

      fill_data_table_accessories_parts : async function(pData) {
        dt_accessories_parts.search('').columns().search('').clear().draw();
        dt_accessories_parts.rows.add(pData).draw(true);
      },

      fill_data_table_accessories_raw_materials : async function(pData) {
        dt_accessories_raw_materials.search('').columns().search('').clear().draw();
        dt_accessories_raw_materials.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- REQUEST DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      api_get_catalogue_details : async function (pCatalogue_id) {
        return await f_api({
          query: `query{
            GQL_MFG_Parts_Get(parts_ctlg_id: ${pCatalogue_id}) {
              parts_ctlg_id
              product_name
              product_class_id
              product_class
              wood_type
              wood_piece_qty
              images_path
              parts_i_json { sqno, item_id, item_sku, item_desc, size, unit, unit_desc, price, qty, total_amount, total_size, uuid }
              parts_ia_json { sqno, item_id, item_sku, item_desc, qty, unit, unit_desc, price, total_amount, location, group, uuid }
              parts_ii_json { sqno, item_id, item_sku, item_desc, size, unit, unit_desc, price, qty, total_amount, total_size, uuid } 
              parts_iia_json { sqno, item_id, item_sku, item_desc, qty, unit, unit_desc, price, total_amount, location, group, uuid }
              parts_iii_json { sqno, item_id, item_sku, item_desc, size, unit, unit_desc, price, qty, total_amount, total_size, uuid }
              parts_iiia_json { sqno, item_id, item_sku, item_desc, qty, unit, unit_desc, price, total_amount, location, group, uuid }
              parts_iv_json { sqno, item_id, item_sku, item_desc, size, unit, unit_desc, price, qty, total_amount, total_size, uuid }
              parts_iva_json { sqno, item_id, item_sku, item_desc, qty, unit, unit_desc, price, total_amount, location, group, uuid }
            }
          }`
        }).catch(error => { console.log(error); });
      },

      api_create_catalogue_detail : async function (pCatalogue_id, data) {
        // let json = JSON.stringify(`[{\"sqno\":3,\"item_id\":1,\"qty\":1,\"unit\":\"KG\",\"price\":12,\"location\":\"123\",\"group\":\"ASASD\"}]`);

        let arr_data = [{"sqno":1,"item_id":1,"qty":1,"unit":"KG","price":12,"location":"123","group":"ASASD"}];
        let json = arr_data.toString();
        // let json = JSON.stringify(arr_data.toString());

        console.log('json');
        console.log(json);
        return await f_api({
          query: `mutation {
            GQL_MFG_Parts_CTLG_Create_Details (
              parts_ctlg_id: ${pCatalogue_id}
              section:  PC_IA_MACHINING_RAW_MATERIALS 
              json: ${json}
            ){
              Level Message ID Status KEY_CODE
            }
          }`
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}","{{$catalogue_id}}");
  try{
    document.title = "{{ config('app.project_name') }} | Documents Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>