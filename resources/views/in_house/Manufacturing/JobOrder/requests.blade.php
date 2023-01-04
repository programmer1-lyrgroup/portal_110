<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Manufacturing </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-muted' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/mf/manufacturing/job_order/requests"> Job Order </a>
          </li>
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/mf/manufacturing/job_order/requests"> Requests </a>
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
              <a href="javascript:;" class="navi-link" onclick="$(`#div_modal_craate_job_order_request_form_{{$ObjectSuffix}}`).modal('toggle')">
                <span class="navi-icon"><i class="flaticon-add text-primary"></i></span>
                <span class="navi-text"> Create Job Order Request </span>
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
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_job_order_requests_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Create Form Modal -->
<div class="modal fade" id="div_modal_craate_job_order_request_form_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header violet p-4">
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> CREATE JOB ORDER REQUEST </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <form class="form" id="form_create_job_order_request_{{$ObjectSuffix}}">
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_job_order_purchase_number_{{$ObjectSuffix}}"> PURCHASE ORDER NUBMER </label>
              <input type="text" name="purchase_number" class="form-control" id="input_job_order_purchase_number_{{$ObjectSuffix}}" maxlength="10" disabled>
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_job_order_number_{{$ObjectSuffix}}"> JOB ORDER NUMBER </label>
              <input type="text" name="number" class="form-control" id="input_job_order_number_{{$ObjectSuffix}}" disabled>
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_job_order_due_date_{{$ObjectSuffix}}"> DUE DATE </label>
              <input type="text" name="due_date" class="form-control" id="input_job_order_due_date_{{$ObjectSuffix}}" maxlength="10" disabled>
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_job_order_date_{{$ObjectSuffix}}"> DATE </label>
              <input type="text" name="date" class="form-control" id="input_job_order_date_{{$ObjectSuffix}}" maxlength="10" disabled>
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-12">
              <label class="col-form-label" for="input_job_order_product_model_{{$ObjectSuffix}}"> PRODUCT MODEL </label>
              <select name="product_model" class="form-control" style="width: 100% !important;" id="input_job_order_product_model_{{$ObjectSuffix}}"></select>
            </div>
          </div>
          <div class="form-group row mb-1">
            <div class="col-6">
              <label class="col-form-label" for="input_order_job_product_classification_{{$ObjectSuffix}}"> PRODUCT CLASSIFICATION </label>
              <input type="text" name="product_classification" class="form-control" id="input_order_job_product_classification_{{$ObjectSuffix}}" maxlength="15" disabled autocomplete="off">
            </div>
            <div class="col-6">
              <label class="col-form-label" for="input_job_order_quantity_{{$ObjectSuffix}}"> QUANTITY </label>
              <input type="number" name="quantity" class="form-control" id="input_job_order_quantity_{{$ObjectSuffix}}" maxlength="15" disabled autocomplete="off">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-success font-weight-bold" id="save_job_order_request_button_{{$ObjectSuffix}}"><i class="fas fa-window-close"></i> Create </button>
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
    let dt_job_order_request;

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

    let pfn_init_datepicker = async function (pDateId, startDate = null, endDate = null) {
      $(pDateId).datepicker({
        todayHighlight: true,
        autoclose: true,
        changeMonth: true,
        changeYear: true,
        todayBtn: "linked",
        clearBtn: true,
        format: 'mm/dd/yyyy',
        orientation: "bottom auto",
        startDate: (startDate) ? startDate.format('MM/DD/Y') : startDate,
        endDate: (endDate) ? endDate.format('MM/DD/Y') : endDate 
      });
    }

    // ----------------------------------------------------- API ---------------
    let f_api = async function (pdata = null) {
      return await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let api_get_catalogues = async function () {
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
              product_class_id,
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
    };

    let api_get_job_order_requests = async function () {
      return await f_api({
        query: `query joblist{
          GQL_MFG_Job_Order_List {
            data {
              jo_id
              jo_no
              po_no
              jo_date
              due_date
              parts_ctlg_product_name
              product_class
              quantity
              updated_at
              updated_by_name
            }
          }
        }`
      }).catch(error => { console.log(error); });
    };

    let api_create_job_order_request = async function () {
      let data = await f_get_job_order_request_form();
      console.log(data);
      return await f_api({
        query: `mutation {
          GQL_MFG_Job_Order_Create(
            po_no: "${data.purchase_number}"
            due_date: "${moment(data.due_date).format('Y-MM-DD')}"
            product_class_id: ${data.product_classification_id}
            quantity: ${data.quantity}
            parts_ctlg_id: ${data.product_model_id}
          ) { Level Message ID Status }
        }`
      }).catch(error => { console.log(error); });
    };

    let f_disable_job_order_form = async function (disable = true) {
      $(`#input_job_order_purchase_number_${ObjectSuffix}`).prop('disabled', disable).prop('autocomplete', 'off');
      $(`#input_job_order_number_${ObjectSuffix}`).prop('disabled', true);
      $(`#input_job_order_date_${ObjectSuffix}`).prop('disabled', true).prop('readonly', !true);
      $(`#input_job_order_due_date_${ObjectSuffix}`).prop('disabled', disable).prop('readonly', !disable);
      $(`#input_order_job_product_classification_${ObjectSuffix}`).prop('disabled', disable).prop('readonly', !disable);
      $(`#input_job_order_quantity_${ObjectSuffix}`).prop('disabled', disable);
    };

    // ----------------------------------------------------- SETTER ---------------
    let f_set_job_order_request_form = async function (pData = {}) {
      $(`#input_job_order_number_${ObjectSuffix}`).val('<AUTO>');
      $(`#input_job_order_date_${ObjectSuffix}`).val(moment().format('MM/DD/Y'));
      $(`#input_job_order_purchase_number_${ObjectSuffix}`).val(pData.purchase_number);
      $(`#input_job_order_due_date_${ObjectSuffix}`).val(pData.due_date);
      $(`#input_order_job_product_classification_${ObjectSuffix}`).val(pData.product_classification);
      $(`#input_job_order_quantity_${ObjectSuffix}`).val(pData.quantity);

      await api_get_catalogues().then( async response => {
        if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
        else {
          $(`#input_job_order_product_model_${ObjectSuffix}`).html('');
          $(`#input_job_order_product_model_${ObjectSuffix}`).append(`<option value="" disabled selected> </option>`);                
          $(response.data.data.GQL_MFG_Parts_Lists.data).each(function( index, value ) {
            $(`#input_job_order_product_model_${ObjectSuffix}`).append(
              `<option value="${value.parts_ctlg_id}" data-descr="${value.business_unit}" product-class="${value.product_class}" product-class-id="${value.product_class_id}"> ${value.product_name} </option>`
            ); 
          });
        }
      });    
    };

    let f_set_job_order_request_table = async function () {
      await api_get_job_order_requests().then( async response => {
        if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
        else {
          dt_job_order_request.search('').columns().search('').clear().draw();
          dt_job_order_request.rows.add(response.data.data.GQL_MFG_Job_Order_List.data).draw(true);
        }
      });

    };

    // ----------------------------------------------------- GETTER ---------------
    let f_get_job_order_request_form = async function () {
      return {
        number: $(`#input_job_order_number_${ObjectSuffix}`).val(),
        date: moment($(`#input_job_order_date_${ObjectSuffix}`).val()).format('MM/DD/Y'),
        purchase_number: $(`#input_job_order_purchase_number_${ObjectSuffix}`).val(),
        due_date: moment($(`#input_job_order_due_date_${ObjectSuffix}`).val()).format('MM/DD/Y'),
        product_model_id: $(`#input_job_order_product_model_${ObjectSuffix}`).val(),
        product_classification: $(`#input_order_job_product_classification_${ObjectSuffix}`).val(),
        product_classification_id: $(`#input_order_job_product_classification_${ObjectSuffix}`).attr('product-class-id'),
        quantity: $(`#input_job_order_quantity_${ObjectSuffix}`).val()
      };
    };


    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        page_code.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_search_" + ObjectSuffix).on("click", function () {
          index_group_summary.get_data_groups();
        });

        jQuery(`#save_job_order_request_button_${ObjectSuffix}`).click(function(e){
          form_validation_parts_catalogue.validate().then( async response => {
            if(response === 'Valid') {
              await api_create_job_order_request().then( async response => {
                if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
                else Swal.fire({ title: "SUCCESS", text: '', icon: 'success' });
              });
              $(`#div_modal_craate_job_order_request_form_{{$ObjectSuffix}}`).modal('toggle');
              await f_set_job_order_request_table();
            } else Swal.fire({ icon: 'error', title: 'Error', text: 'Check input fields.' });
          });
        });

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
        $(`#input_job_order_product_model_${ObjectSuffix}`).on("change", async function(e){
          console.log( $(this).find(':selected').val() );
          $(`#input_order_job_product_classification_${ObjectSuffix}`).val($(this).find(':selected').attr('product-class')).attr('product-class-id', $(this).find(':selected').attr('product-class-id'));          
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        await pfn_init_datepicker(`#input_job_order_date_${ObjectSuffix}`, null, moment());
        await pfn_init_datepicker(`#input_job_order_due_date_${ObjectSuffix}`, moment(), null);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([{ input_id: `#input_job_order_product_model_${ObjectSuffix}`, place_holder: "Select Product" }]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();
          
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        await page_code.init_modal(`#div_modal_craate_job_order_request_form_${ObjectSuffix}`);

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await f_disable_job_order_form(false);
        await f_set_job_order_request_form();
        await f_set_job_order_request_table();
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
          { data: "jo_date", title: "<b> J.O DATE </b>"},
          { data: "jo_no", title: "<b> J.O NUMBER </b>"},
          { data: "po_no", title: "<b> P.O NUMBER </b>" },
          { data: null, title: "<b> ITEM DESCRIPTION </b>"},  // parts_ctlg_product_name + product_class
          { data: "quantity", title: "<b> QTY </b>"},
          { data: "due_date", title: "<b> DUE DATE </b>"},
          { data: "updated_by_name", title: "<b> RESPONSIBLE </b>"},
          { data: "updated_at", title: "<b> LASTUPDATE </b>"}
        ];
        let columnDefs = [
          { targets: [0], className: "text-nowrap align-baseline" },
          { targets: [1], className: "text-nowrap align-baseline" },
          { targets: [2], className: "text-nowrap align-baseline" },
          { targets: [3], className: "text-nowrap align-baseline",
            render: function (data, type, row, meta) {
              return `${row.parts_ctlg_product_name} ${row.product_class}`;
            }
          },
          { targets: [4], className: "text-nowrap align-baseline" },
          { targets: [5], className: "text-nowrap align-baseline",
            render: function (data, type, row, meta) {
              return `<span class="text-danger" title="${moment(data).format('MMMM DD, Y')}"> ${moment(data).fromNow()} </span>`;
            }
          },
          { targets: [6], className: "text-nowrap align-baseline" },
          { targets: [7], className: "text-nowrap align-baseline" }
        ];
        dt_job_order_request = await f_data_table(`#table_job_order_requests_${ObjectSuffix}`, columns, columnDefs);
        dt_job_order_request.columns.adjust().draw();
      },

      // -------------------------------------------------------------------------------------
      // -- REQUEST DATA (API) ---------------------------------------------------------------
      // -------------------------------------------------------------------------------------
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
          document.getElementById("form_create_job_order_request_{{$ObjectSuffix}}"), {
            fields: {
              purchase_number: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  stringLength:{
                    min: 2, max: 250,
                    message: 'The customer name must be more than 2 and less than 250 characters long.'
                  },
                  regexp: {
                    regexp: /^[a-zA-Z0-9_ ]+$/,
                    message: 'The customer name can only consist of alphabets, numbers, underscore and spaces.'
                  }
                }
              },
              date: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  regexp: {
                    regexp: /^[0-9/]+$/,
                    message: 'The Due Date format (MM/DD/YYYY).'
                  }
                }
              },
              due_date: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  regexp: {
                    regexp: /^[0-9/]+$/,
                    message: 'The Due Date format (MM/DD/YYYY).'
                  }
                }
              },
              product_model: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              product_classification: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  }
                }
              },
              quantity: {
                validators: {
                  notEmpty: {
                    message: 'This field is required.'
                  },
                  regexp: {
                    regexp: /^[0-9]+$/,
                    message: 'The customer name can only consist of numbers.'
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

