<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Manufacturing </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/mf/manufacturing/parts_catalogues"> Parts Catalogues </a>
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
              <a href="javascript:;" class="navi-link" onclick="jQuery(`#div_modal_craate_catalogue_form_{{$ObjectSuffix}}`).modal('toggle')">
                <span class="navi-icon"><i class="flaticon-add text-primary"></i></span>
                <span class="navi-text"> Create Request </span>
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
      <div class="card-body pt-5">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_catalogues_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Create Form Modal -->
<div class="modal fade" id="div_modal_craate_catalogue_form_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> CREATE NEW PARTS CATALOGUE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <form class="form" id="form_new_catalogue_{{$ObjectSuffix}}">
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_catalogue_product_name_{{$ObjectSuffix}}"> PRODUCT NAME / MODEL </label>
              <input type="text" name="product_name" class="form-control" id="input_catalogue_product_name_{{$ObjectSuffix}}" maxlength="50" disabled>
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_catalogue_product_classification_{{$ObjectSuffix}}"> PRODUCT CLASSIFICATION </label>
              <select name="input_catalogue_product_classification_{{$ObjectSuffix}}" class="form-control" style="width: 100% !important;" id="input_catalogue_product_classification_{{$ObjectSuffix}}">
                <option value="" disabled selected> --Select branch-- </option>
              </select>
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_catalogue_wood_type_{{$ObjectSuffix}}"> WOOD TYPE </label>
              <select name="input_catalogue_wood_type_{{$ObjectSuffix}}" class="form-control" style="width: 100% !important;" id="input_catalogue_wood_type_{{$ObjectSuffix}}">
                <option value="" disabled selected> --Select branch-- </option>
              </select>
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_catalogue_wood_piece_{{$ObjectSuffix}}"> WOOD PIECE (QUANTITY) </label>
              <input type="number" name="wood_piece" class="form-control" id="input_catalogue_wood_piece_{{$ObjectSuffix}}" maxlength="15" disabled autocomplete="off">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="save_catalogue_form_{{$ObjectSuffix}}"><i class="fas fa-window-close"></i> Create </button>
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
    let ObjectSuffix, CSRF_token;
    let dt_catalogues;

    let form_validation_parts_catalogue;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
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

    let f_disable_parts_catalogue_form = async function (disable = true) {
      $(`#input_catalogue_product_name_${ObjectSuffix}`).prop('disabled', disable);
      $(`#input_catalogue_product_classification_${ObjectSuffix}`).prop('disabled', disable);
      $(`#input_catalogue_wood_type_${ObjectSuffix}`).prop('disabled', disable);
      $(`#input_catalogue_wood_piece_${ObjectSuffix}`).prop('disabled', disable);
    };

    let f_clear_parts_catalague_form = async function () {
      $(`#input_catalogue_product_name_${ObjectSuffix}`).val('');
      $(`#input_catalogue_product_classification_${ObjectSuffix}`).val('');
      $(`#input_catalogue_wood_type_${ObjectSuffix}`).val('');
      $(`#input_catalogue_wood_piece_${ObjectSuffix}`).val('');
    }

    let pfn_init_select2 = async function (data = []) {
      await jQuery(data).each(function( index, value ) {
        jQuery(value.input_id).select2({
          placeholder: value.place_holder,
          allowClear: true,
          dropdownAutoWidth : true,
          maximumSelectionLength: 20,
          matcher: modelSelectMatcher
        });
      });

      function modelSelectMatcher(params, data) {
        data.parentText = data.parentText || "";

        // Always return the object if there is nothing to compare
        if ($.trim(params.term) === '') return data;

        // Do a recursive check for options with children
        if (data.children && data.children.length > 0) {
          // Clone the data object if there are children
          // This is required as we modify the object to remove any non-matches
          var match = $.extend(true, {}, data);

          // Check each child of the option
          for (var c = data.children.length - 1; c >= 0; c--) {
            var child = data.children[c];
            child.parentText += data.parentText + " " + data.text;

            var matches = modelSelectMatcher(params, child);

            // If there wasn't a match, remove the object in the array
            if (matches == null) match.children.splice(c, 1);
          }

          // If any children matched, return the new object
          if (match.children.length > 0) return match;

          // If there were no matching children, check just the plain object
          return modelSelectMatcher(params, match);
        }

        // If the typed-in term matches the text of this term, or the text from any parent term, then it's a match.
        var original = (data.parentText + ' ' + data.text).toUpperCase();
        var term = params.term.toUpperCase();

        // Check if the text contains the term
        if (original.indexOf(term) > -1) return data;

        // If it doesn't contain the term, don't return anything
        return null;
      }
    };

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        page_code.initiate_page();

        f_disable_parts_catalogue_form(false);

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_search_" + ObjectSuffix).on("click", function () {
          index_group_summary.get_data_groups();
        });

        jQuery(`#save_catalogue_form_${ObjectSuffix}`).click(function(e){
          form_validation_parts_catalogue.validate().then( async response => {
            if(response === 'Valid') {
              await page_code.api_create_catalogue().then( async response => {
                console.log(response);
                if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
                else console.log(response.data.data);
              });
            } else {
              Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
            }
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([
          { input_id: `#input_catalogue_wood_type_${ObjectSuffix}`, place_holder: "Select Type of Wood" },
          { input_id: `#input_catalogue_product_classification_${ObjectSuffix}`, place_holder: "Select Product Classification" }
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();
          
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        await page_code.init_modal(`#div_modal_craate_catalogue_form_${ObjectSuffix}`);

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await page_code.api_get_catalogues().then( async response => {
          if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          else page_code.fill_data_table_catalogues(response.data.data.GQL_MFG_Parts_Lists.data);
        });

        await page_code.api_get_wood_type().then( async response => {
          $(response.data.data.GQL_MFG_Libraries).each(function( index, value ) {
            if (value.Description !== 'WOOD TYPE') $(`#input_catalogue_wood_type_${ObjectSuffix}`).append(`<option>${value.Description}</option>`); 
          });
        });

        await page_code.api_get_product_classification().then( async response => {
          $(response.data.data.GQL_MFG_ProductClassification).each( function ( index, value ) {
            if (value.Description !== 'WOOD TYPE') $(`#input_catalogue_product_classification_${ObjectSuffix}`).append(`<option value="${value.id}">${value.description}</option>`); 
          });
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++

        // +++++ init validations ++++++++++++++++++++++++++++++
        await page_code.validate_create_catalogue_form();

        // +++++ init maxlenght ++++++++++++++++++++++++++++++++++++
        /*await page_code.validate_maxlength([
          { input_id: `#input_catalogue_product_name_${ObjectSuffix}`},
          { input_id: `#input_catalogue_product_classification_${ObjectSuffix}`},
          { input_id: `#input_catalogue_wood_type_${ObjectSuffix}`},
          { input_id: `#input_catalogue_wood_piece_${ObjectSuffix}`},
        ]);*/
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns = [
          { data: "parts_ctlg_id", title: "<b> # </b>"},
          { data: "product_name", title: "<b> PRODUCT NAME </b>"},
          { data: "product_class", title: "<b> PRODUCT DESCRIPTION </b>" },
          { data: "i_wood_parts_amount", title: "<b> TOTAL WOOD SKU </b>"},
          { data: "ia_raw_materials_amount", title: "<b> TOTAL WOOD QUANTITY </b>"},
          { data: "ii_assembly_parts_amount", title: "<b> TOTAL RM SKU </b>"},
          { data: "iia_assembly_raw_materials_amount", title: "<b> OVERALL COST </b>"}
        ];
        let columnDefs = [
          { targets: [0], width: 5, className: "align-baseline", searchable: false, render: function (data, type, row, meta) { return meta.row + 1; }},
          { targets: [1], className: "text-nowrap align-baseline",
            render: function (data, type, row, meta) {
              return `
                <button type="button" class="btn btn-link-primary font-weight-bold"
                  onclick="javascript:MainApp.setPage(this);" 
                  attr-href="{{url('/')}}/mf/manufacturing/parts_catalogue/show/${row.parts_ctlg_id}"
                  title="Click to show details">
                  ${data}
                </button>`;
            }
          },
          { targets: [2], className: "text-nowrap align-baseline", 
            render: function (data, type, row, meta) {
              return `${data} ${row.product_name}`;
            }
          },
          { targets: [3], className: "text-nowrap align-baseline" },
          { targets: [4], className: "text-nowrap align-baseline" },
          { targets: [5], className: "text-nowrap align-baseline" },
          { targets: [6], className: "text-nowrap align-baseline" }
        ];
        dt_catalogues = await f_data_table(`#table_catalogues_${ObjectSuffix}`, columns, columnDefs);
        dt_catalogues.columns.adjust().draw();
      },

      fill_data_table_catalogues : async function(pData) {
        dt_catalogues.search('').columns().search('').clear().draw();
        dt_catalogues.rows.add(pData).draw(true);
      },

      // -------------------------------------------------------------------------------------
      // -- REQUEST DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      api_get_catalogues : async function () {
        return await f_api({
          query: `query {
            GQL_MFG_Parts_Lists(
              product_name:""
              first: 10000
              page:1
              order_by:[{column:"parts.created_at", order:DESC}]
            ){
              paginatorInfo{ count, currentPage, total}
              data{
                parts_ctlg_id,
                product_name,
                product_class,
                wood_type,
                wood_piece_qty,
                i_wood_parts_amount,
                ia_raw_materials_amount,
                ii_assembly_parts_amount,
                iia_assembly_raw_materials_amount,
                iii_finishing_parts_amount,
                iiia_finishing_raw_materials_amount,
                iv_accessories_parts_amount,
                iva_accessories_raw_materials_amount
              }
            }
          }`
        }).catch(error => { console.log(error); });
      },

      api_get_wood_type : async function () {
        return await f_api({
          query: `query {
            GQL_MFG_Libraries ( GroupNo: 0 ) {
              Description
            }
          }`
        }).catch(error => { console.log(error); });
      },

      api_get_product_classification : async function () {
        return await f_api({
          query: `query {
            GQL_MFG_ProductClassification {
              id
              description
            }
          }`
        }).catch(error => { console.log(error); });
      },

      api_create_catalogue : async function () {
        let oss1 = $(`#input_catalogue_product_name_${ObjectSuffix}`).val();
        let oss2 = $(`#input_catalogue_product_classification_${ObjectSuffix}`).val();
        let oss3 = $(`#input_catalogue_wood_type_${ObjectSuffix}`).val();
        let oss4 = $(`#input_catalogue_wood_piece_${ObjectSuffix}`).val();

        return await f_api({
          query: `mutation {
            GQL_MFG_Parts_CTLG_Create_Main_Table (
              product_name: "${oss1}"
              product_class_id: ${oss2}
              wood_type: "${oss3}"
              wood_piece_qty: ${oss4}
            ) {
              Level Message ID Status
            }
          }`
        }).catch(error => { console.log(error); });
      },

      // -------------------------------------------------------------------------------------
      // -- MODALS ---------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_modal:function(p_modal_id){
        jQuery(p_modal_id).modal({ backdrop:"static", keyboard:true, focus:true, show:false });
      },

      // -------------------------------------------------------------------------------------
      // -- VALIDATION FUNCTION --------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      validate_create_catalogue_form : function () {
        form_validation_parts_catalogue = FormValidation.formValidation(
          document.getElementById("form_new_catalogue_{{$ObjectSuffix}}"), {
            fields: {
              product_name: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  stringLength:{
                    min: 2, max: 50,
                    message: 'The customer name must be more than 2 and less than 50 characters long.'
                  },
                  regexp: {
                    regexp: /^[a-zA-Z0-9_ ]+$/,
                    message: 'The customer name can only consist of alphabets, numbers, underscore and spaces.'
                  }
                }
              },
              product_classification: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  regexp: {
                    regexp: /^[0-9]+$/,
                    message: 'The customer name can only consist of alphabets, numbers, underscore and spaces.'
                  }
                }
              },
              wood_type: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              wood_piece: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  regexp: {
                    regexp: /^[0-9]+$/,
                    message: 'The customer name can only consist of alphabets, numbers, underscore and spaces.'
                  }
                }
              }
            },
            plugins:{
              bootstrap: new FormValidation.plugins.Bootstrap({
                eleInvalidClass: '',
                eleValidClass: '',
              }),
              excluded: new FormValidation.plugins.Excluded({
                excluded: function (field, ele, eles) {
                  return (field === "text_date_expiration_{{$ObjectSuffix}}" && $('#text_checkbox_date_expiration_{{$ObjectSuffix}}').is(":checked"));
                },
              }),
            }
          }
        );
      },

      validate_maxlength : function (input_ids = []) {
        jQuery(input_ids).each(function( index, value ) {
          jQuery(value.input_id).maxlength({
            placement: 'bottom-left',
            warningClass: "label label-success label-rounded label-inline",
            limitReachedClass: "label label-warning label-rounded label-inline"
          });
        });
      }
    };
  }();
</script>

<script type="text/javascript">
  page_code.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Transactions Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>

