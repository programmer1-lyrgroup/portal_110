<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Operation Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class='text-primary' onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/audit/archive/groups"> Summary</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
        <a href="#" class="btn btn-light-success font-weight-bolder btn-sm mr-lg-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="icon icon-md flaticon-interface-1"></i> Actions
        </a>
        <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
          <ul class="navi navi-hover py-5">
            <li class="navi-header">
              <span class="text-primary text-uppercase font-weight-bold"> Export Documents </span>
            </li>
            <li class="navi-item">
              <a href="{{ route('z010.documents.export_excel') }}" class="navi-link">
                <span class="navi-icon"><i class="mdi mdi-printer mdi-24px text-info mr-2"></i></span>
                <span class="navi-text"> Excel  </span>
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
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_filter_store_code_{{$ObjectSuffix}}"> Store Code: </label>
            <select name="text_filter_store_code_{{$ObjectSuffix}}" class="form-control" style="width: 100% !important;" id="text_filter_store_code_{{$ObjectSuffix}}">
              <option value="" disabled selected> --Select store code-- </option>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_filter_document_type_{{$ObjectSuffix}}"> Document Type: </label>
            <select name="text_filter_document_type_{{$ObjectSuffix}}" class="form-control" style="width: 100% !important;" id="text_filter_document_type_{{$ObjectSuffix}}">
              <option value="" disabled selected> --Select store code-- </option>
            </select>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_filter_month_year_{{$ObjectSuffix}}"> Document Date </label>
            <input type="text" class="form-control" id="text_filter_month_year_{{$ObjectSuffix}}" maxlength="14" readonly />
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_filter_location_{{$ObjectSuffix}}"> Location </label>
            <input type="text" class="form-control" id="text_filter_location_{{$ObjectSuffix}}" maxlength="14"/>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="table_documents_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="div_modal_group_details_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target bg-info text-uppercase" id="text_lastupdate_details_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 150px;"></div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Document Details </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="form-group row mb-1">
          <div class="col-6">
            <label class="col-form-label" for="text_branch_details_{{$ObjectSuffix}}"> Branch </label>
            <input type="text" class="form-control" id="text_branch_details_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label class="col-form-label" for="text_business_unit_details_{{$ObjectSuffix}}"> Business Unit </label>
            <input type="text" class="form-control" id="text_business_unit_details_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-1">
          <div class="col-6">
            <label class="col-form-label" for="text_document_type_details_{{$ObjectSuffix}}"> Document Type </label>
            <input type="text" class="form-control" id="text_document_type_details_{{$ObjectSuffix}}" disabled>
          </div>
          <div class="col-6">
            <label class="col-form-label" for="text_group_date_details_{{$ObjectSuffix}}"> Date </label>
            <input type="text" class="form-control" id="text_group_date_details_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <div class="form-group row mb-1">
          <div class="col-12">
            <label class="col-form-label" for="text_location_details_{{$ObjectSuffix}}"> Location </label>
            <input type="text" class="form-control" id="text_location_details_{{$ObjectSuffix}}" disabled>
          </div>
        </div>
        <hr class="dotted mt-5">
        <div class="form-group row mb-1">
          <div class="col-12">
            <h3 class="font-size-lg text-dark font-weight-bold"> TRANSACTIONS HISTORY </h3>
          </div>
        </div>
        <div class="form-group row mb-1">
          <div class="col-12">
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%
        " id="table_document_transactions_{{$ObjectSuffix}}"></table>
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
  var page_code = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix, CSRF_token;
    let dt_documents, dt_document_transactions;

    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let pfn_data_table = async (table_name, columns, columnDefs) => {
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

    let pfn_for_modal_data_table = async (table_name, columns, columnDefs) => {
      return $(table_name).DataTable({
        responsive: false,
        Destroy:true,
        paging: false,
        searching: false,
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

    let pfn_init_modal = async (data = []) => {
      await jQuery(data).each(function( index, value ) {
        $(value.modal_id).modal({ backdrop:"static", keyboard:true, focus:true, show:false });
      });
    };

    let pfn_init_datepicker_month_year = async (data = []) => {
      await jQuery(data).each(function( index, value ) {
        $(value.input_id).datepicker({
          todayHighlight: true,
          autoclose: true,
          clearBtn: true,
          format: "MM yyyy",
          orientation: "bottom auto",
          startView: "months",
          minViewMode: "months"
        });
      });
    };

    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: 'POST',
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_store_codes = async function () {
      return await pfn_api(`{{url('audit/archive/external/branch/branches')}}`).catch(error => { console.log(error); });
    };

    let get_data_api_document_types = async function () {
      return await pfn_api(`{{url('audit/archive/library/documentTypes')}}`).catch(error => { console.log(error); });
    };

    let get_data_api_documents = async function () {
      let filter = await get_data_filter_document();
      console.log(filter);
      return await pfn_api(`{{url('audit/archive/groups')}}`,{
        store_code: filter.store_code,
        document_type: filter.document_type,
        month_year: filter.month_year,
        location: filter.location
      }).catch(error => { console.log(error); });
    };

    let get_data_filter_document = async function () {
      let filter_month_year = $(`#text_filter_month_year_${ObjectSuffix}`).val();
      return {
        store_code: $(`#text_filter_store_code_${ObjectSuffix}`).val(),
        document_type: $(`#text_filter_document_type_${ObjectSuffix}`).val(),
        month_year: (moment(filter_month_year).format('Y-MM-DD') == 'Invalid date') ? '' : moment(filter_month_year).format('Y-MM-DD'),
        location: $(`#text_filter_location_${ObjectSuffix}`).val(),
      };
    };

    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;

        page_code.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        $(`#button_search_${ObjectSuffix}`).on("click", async () => {
          await get_data_api_documents().then( response => {
            page_code.fill_data_table_documents(response.data.data);
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        await pfn_init_datepicker_month_year([
          { input_id: `#text_filter_month_year_${ObjectSuffix}` }
        ]);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([
          { input_id: `#text_filter_store_code_${ObjectSuffix}`, place_holder: "Select store code" },
          { input_id: `#text_filter_document_type_${ObjectSuffix}`, place_holder: "Select document type" }
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();
          
        // +++++ init modals +++++++++++++++++++++++++++++++++++
        await pfn_init_modal([
          { modal_id: `#div_modal_group_details_${ObjectSuffix}`}
        ]);

        // +++++ Set Default value +++++++++++++++++++++++++++++
        await get_data_api_store_codes().then( async response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else {
            let bu_comp_code = '', options = '', company_group = 0;
            $(response.data.data).each(function( index, value ) {
              if(bu_comp_code != `${value.bu_code_alpha}-${value.co_code}` ){
                if(company_group==1){
                  options = options + '</optgroup>';
                  company_group = 0;
                }
                company_group = 1;
                options = options + `<optgroup label="[${value.bu_code_alpha}] - (${value.co_code} - ${value.company})">`;
                bu_comp_code = `${value.bu_code_alpha}-${value.co_code}`;
              }
              options = options + `<option value="${value.new_bchdept_code}" data-descr="${value.business_unit}" bu-code="${value.bu_code}">${value.new_bchdept_code} - ${value.branch_dept}</option>`;
            });
            if(company_group==1){
              options = options + '</optgroup>';
              company_group = 0;
            }
            $(`#text_filter_store_code_${ObjectSuffix}`).append(options); 
          }
        });

        await get_data_api_document_types().then( async response => {
          if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
          else {
            $(response.data.data).each(function( index, value ) {
              $(`#text_filter_document_type_${ObjectSuffix}`).append(`<option value="${value.LibCode}"> ${value.Description} </option>`);
            });
          }
        });

        await get_data_api_documents().then( response => {
          console.log(response);
          page_code.fill_data_table_documents(response.data.data);
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
        // +++++ init maxlenght ++++++++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_documents = [
          {
            data: null,
            defaultContent: `
              <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                <button class="btn btn-light-primary btn-icon" id="button_group_details" title='Open group'><i class="far fa-folder-open"></i></button>
              </div>
            `,
            title: "<b>ACTION</b>"
          }
          ,{ data: "branch.name", title: "<b> STORED CODE </b>"}
          ,{ data: "branch.company", title: "<b> COMPANY NAME </b>"}
          ,{ data: "document_type.Description", title: "<b class='text-nowrap'> DOCUMENT TYPE </b>"}
          ,{ data: "month_year", title: "<b class='text-nowrap'> DATE </b>"}
          ,{ data: "location", title: "<b> LOCATION </b>"}
          ,{ data: "lastupdate", title: "<b> LASTUPDATE </b>"}
          ,{ data: "group_id", title: "<b>IDs</b>"}
        ];
        let columnDefs_documents = [
          { targets: [0], width: 3, searchable:false, orderable: false },
          { targets: [1], width: 70, className: "text-nowrap",
            render: function (data, type, row, meta) { return `[${row.branch.new_bchdept_code}] ${data}`; }
          },
          { targets: [2], width: 70, className: "text-nowrap" },
          { targets: [3], width: 100 },
          { targets: [4], width: 50,
            render: function(data, type, full, meta){ return moment(data).format('MM-YY'); }
          },
          { targets: [5], width: 10, className: "text-uppercase" },
          { targets: [6],width: 100, visible: false, searchable: false, orderable: true,
            render: function(data, type, full, meta){ return moment(data).format('Y-MM-DD HH:mm'); }
          },
          { targets: [7], visible: false,searchable:false, orderable: false }
        ];
        dt_documents = await pfn_data_table(`#table_documents_${ObjectSuffix}`, columns_documents, columnDefs_documents);
        dt_documents.columns.adjust().draw();
        page_code.action_dt_documents();

        let columns_document_transactions = [
          { data: "reference_number", title: "<b> RR MUMBER </b>"}
          ,{ data: "remarks", title: "<b> REMARKS </b>"}
          ,{ data: "received_by", title: "<b> RECEIVED BY </b>"}
          ,{ data: "submitted_by", title: "<b> SUBMITTED BY </b>"}
          ,{ data: "transaction_id", title: "<b>IDs</b>"}
          ,{ data: null, defaultContent: AppUtility.uuidv4(), title: "<b>UUID</b>"}
        ];
        let columnDefs_document_transactions = [
          { targets: [0], width: 90 },
          { targets: [1], width: 80, className: "text-uppercase",
            render: function(data, type, full, meta){ return data; }
          },
          { targets: [2], width: 100, searchable: true, orderable: true },
          { targets: [3], width: 100, searchable: true, orderable: true },
          { targets: [4],width: 170, visible: false,searchable:false,"orderable": false },
          { targets: [5],width: 170, visible: false,searchable:false,"orderable": false }
        ];
        dt_document_transactions = await pfn_for_modal_data_table(`#table_document_transactions_${ObjectSuffix}`, columns_document_transactions, columnDefs_document_transactions);
        dt_document_transactions.columns.adjust().draw();
      },

      fill_data_table_documents: async (pData) => {
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

      action_dt_documents: async () => {
        $(`#table_documents_${ObjectSuffix} tbody`).on('click',"button#button_group_details", function(e){
          var nRow = $(this).parents('tr')[0];
          var aData = dt_documents.row( nRow ).data();

          $(`#text_branch_details_${ObjectSuffix}`).val(aData.branch.name);
          $(`#text_business_unit_details_${ObjectSuffix}`).val(aData.branch.business_unit);
          $(`#text_document_type_details_${ObjectSuffix}`).val(aData.document_type.Description);
          $(`#text_group_date_details_${ObjectSuffix}`).val(moment(aData.month_year).format('MMMM Y'));
          $(`#text_location_details_${ObjectSuffix}`).val(aData.location);
          $(`#text_lastupdate_details_${ObjectSuffix}`).text(moment(aData.lastupdate).format('MMMM DD, Y'));

          page_code.fill_data_table_group_transactions(aData.transactions);

          $(`#div_modal_group_details_${ObjectSuffix}`).modal('toggle');
        });
      },
      
      fill_data_table_group_transactions:function(pData) {
        dt_document_transactions.search('').columns().search('').clear().draw();
        dt_document_transactions.rows.add(pData).draw(true);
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
