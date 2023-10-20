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
          <div class="col-lg-4 col-md-6 col-sm-12">
            <label class="col-form-label" for="text_filter_store_code_{{$ObjectSuffix}}"> STORE CODE: </label>
            <select name="text_filter_store_code_{{$ObjectSuffix}}" class="form-control" style="width: 100% !important;" id="text_filter_store_code_{{$ObjectSuffix}}">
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
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_date_start_{{$ObjectSuffix}}" data-toggle="tooltip" title="Based on date created."> Date Range: </label>
            <div class="input-group" id="input_filter_date_range_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_date_start_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_date_end_{{$ObjectSuffix}}" placeholder="To" readonly />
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

    let init_range_datepicker = async (data = []) => {
      $(data).each((index, value) => {
        let maxDate = moment();
        let start = moment().subtract(1, 'month');
        let end = maxDate;

        $(value.start_date).val( start.format('MM-DD-YYYY'));
        $(value.end_date).val( end.format('MM-DD-YYYY'));
        $(value.div_date).daterangepicker({
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), maxDate],
            'Last 1 Month': [moment().subtract(1, 'month'), maxDate],
            'Last 1 Year':[moment().subtract(1, 'year'), maxDate],
            'This Month': [moment().startOf('month'), maxDate],
            'This Year': [moment().startOf('year'), maxDate],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
            'From the Beginning': [moment("2022-01-01"), moment()]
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

    // ----------------------------------------------------- API ---------------
    let pfn_api = async function (link, pdata = null) {
      return await axios(`${link}`, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let f_get_data_api_companies = async function () {
      return await pfn_api(`{{ route('z005.companies') }}`).catch(error => { console.log(`ERROR RES: ${error}`); });
    };

    let f_get_data_api_batches = async function () {
      return await pfn_api(`{{ route('z010.batches') }}`, {
        branch_id: $(`#text_filter_store_code_${ObjectSuffix}`).find(':selected').attr('branch-id'),
        document_date: (moment($(`#text_filter_month_year_${ObjectSuffix}`).val()).isValid())? moment($(`#text_filter_month_year_${ObjectSuffix}`).val()).format('YYYY-MM-DD') : null,
        location_name: $(`#text_filter_location_${ObjectSuffix}`).val(),
        date_start: moment($(`#input_filter_date_start_${ObjectSuffix}`).val()).format('YYYY-MM-DD'),
        date_end: moment($(`#input_filter_date_end_${ObjectSuffix}`).val()).format('YYYY-MM-DD')
      }).then( async response => {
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
        $(`#button_search_${ObjectSuffix}`).click( e => {
          dt_batches.search('').columns().search('').clear().draw();
          f_get_data_api_batches();
        });
        
        $(`#table_batches_${ObjectSuffix} tbody`).on('click',"button#button_show_attached_files", async function(e) {
          pfn_api(`{{ route('z010.document.show', ['id' => ':id']) }}`.replace(':id', dt_batches.row( $(this).parents('tr')[0] ).data().id )).then( response => {
            Swal.fire({
              html: `
                <h4> Document Type </h4>
                <ul class="text-left">${JSON.parse(response.data.data).attachments.map(item => `<li>${item.description}</li>`).join('')}</ul>
                <h4> Transactions </h4>
                <ul class="text-left">${JSON.parse(response.data.data).transactions.map(item => `<li>${item.reference_number} | ${ moment(item.reference_date).format('Y-MMMM-DD') } </li>`).join('')}</ul>
              `,
              showConfirmButton: false,
              width: '700px'
            });
          });
        });

        $(`#table_batches_${ObjectSuffix} tbody`).on('click',"button#button_show_details", async function(e) {
          pfn_api(`{{ route('z010.document.show', ['id' => ':id']) }}`.replace(':id', dt_batches.row( $(this).parents('tr')[0] ).data().id )).then( response => {
            Swal.fire({
              html: `<ul class="text-left">${JSON.parse(response.data.data).attachments.map(item => `<li>${item.description}</li>`).join('')}</ul>`,
              showConfirmButton: false,
              width: '700px'
            });
          });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        await init_range_datepicker([
          { start_date: `#input_filter_date_start_${ObjectSuffix}`, end_date: `#input_filter_date_end_${ObjectSuffix}`, div_date: `#input_filter_date_range_div_${ObjectSuffix}` }
        ]);

        await pfn_init_datepicker_month_year([
          { input_id: `#text_filter_month_year_${ObjectSuffix}` }
        ]);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        await pfn_init_select2([
          { input_id: `#text_filter_store_code_${ObjectSuffix}`, place_holder: "Select store code" }
        ]);

        // +++++ init tables +++++++++++++++++++++++++++++++++++
        await page_code.init_data_tables();

        // +++++ init modals +++++++++++++++++++++++++++++++++++
        // +++++ Set Default value +++++++++++++++++++++++++++++
        f_get_data_api_batches();

        await f_get_data_api_companies().then( async response => {
          let current_text = '';
          $(response.data.data).each(function( index, value ) {
            current_text = current_text + `<optgroup label="${value.business_unit.bu_code_alpha} - ${value.name}">`;
            $(value.branches).each(function( index, value2 ) {
              current_text = current_text + `
                <option value="${value2.new_bchdept_code}" branch-id="${value2.id}" branch-name="${value2.name}">
                  ${value2.new_bchdept_code} - ${value2.name}
                </option>`;
            });
            current_text = current_text + `</optgroup>`;
          });
          $(`#text_filter_store_code_${ObjectSuffix}`).append(current_text);
        });

        // +++++ init forms ++++++++++++++++++++++++++++++++++++
        // +++++ init validations ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_tables : async function() {
        let columns_batches = [
          { data: "id", title: "<b> DOCUMENT ID </b>" },
          { data: "branch", title: "<b> STORED CODE </b>" },
          { data: "document_date", title: "<b class='text-nowrap'> DATE </b>" },
          { data: "attachments_count", title: "<b> ATTACHMENTS </b>" },
          { data: "locations", title: "<b> LOCATION </b>" },
          { data: "status", title: "<b class='text-nowrap'> STATUS </b>" },
          { data: "updated_at", title: "<b class='text-nowrap'> LAST UPDATE </b>" }
        ];
        let columnDefs_batches = [
          { targets: [0], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return `<button class="btn btn-link-info font-weight-bold" id="button_show_details"> ${data} documents </button>`; }
          },
          { targets: [1], className: "text-nowrap text-left col-6",
            render: function (data, type, full, meta) {
              return `<span data-toggle="tooltip" title="[${data.company.business_unit.bu_code_alpha}] ${data.company.business_unit.name}"> [${data.new_bchdept_code}] ${data.company.name} - <strong> ${data.name} </strong></span>`;
            }
          },
          { targets: [2], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return moment(data).format('MM-YY'); }
          },
          { targets: [3], className: "text-nowrap col-2",searchable: false , orderable: false,
            render: function (data, type, full, meta) { return `<button class="btn btn-link-info font-weight-bold" id="button_show_attached_files"> ${data} documents </button>`; }
          },
          { targets: [4], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return data[0].name; }
          },
          { targets: [5], className: "text-nowrap col-1",
            render: function (data, type, full, meta) { return `<span class="label label-success label-pill label-inline"> ${data} </span>`; }
          },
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