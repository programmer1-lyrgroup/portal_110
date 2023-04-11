<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Head Office Archive Documents </h5>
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
              <a href="{{ route('z011.files.export_excel') }}" class="navi-link">
                <span class="navi-icon"><i class="flaticon-list-2 text-success"></i></span>
                <span class="navi-text"> Export Excel</span>
              </a>
            </li>
            <li class="navi-item">
              <a href="javascript:;" class="navi-link" id="export_excel_old_{{$ObjectSuffix}}">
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
        <table class="table table-bordered table-head-custom table-checkable table-hover dataTable dtr-inline" style="width:100%" id="dt_documents_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
<!-- Attachment Modal -->
<div class="modal fade" id="div_modal_attachment_{{$ObjectSuffix}}" data-backdrop="static" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target bg-info text-uppercase" id="text_lastupdate_details_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 150px;"></div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Document Details </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;" id="div_body_modal_attachment_{{$ObjectSuffix}}">
        
      </div>
      <div class="modal-footer p-3">
        <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal"><i class="fas fa-window-close"></i> Close </button>
      </div>
    </div>
  </div>
</div>

<script src="{{url('/')}}/assets/js/pages/features/custom/spinners.js"></script>
<script src="{{url('/')}}/plugins/custom/axios/axios.js"></script>
<script type="text/javascript">
  "use strict";
  var index_document_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let CSRF_token;

    let table_name_documents;
    let dt_documents;

    let get_reference_number;
    let get_subject;
    let get_visibility;
    let get_bussiness_unit;
    let get_memo_date_from;
    let get_memo_date_to;

    let set_data_filter;
    let get_data_filter;

    // ----------------------------------------------------- API ---------------
    let pfn_api = async function (link, pdata = null) {
      return await axios(link, {
        method: "post",
        headers: { 'Content-type': 'application/json', 'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}` },
        data: JSON.stringify(pdata)
      });
    };

    let get_data_api_document_categories = async function () {
      return await pfn_api(`{{ url('/portal-gql-api/public/LYRApiGQL@2022') }}`, {
        query: `query{ HO_Archive_Category_Main { code category Categories { code cat_item_code cat_item_name } } }`
      }).catch(error => { console.log(error); });
    };

    // let pfn_set_document_filter = async function () {
    //   jQuery("#text_incoming_rr_number_" + ObjectSuffix ).prop('disabled', false);
    //   jQuery("#text_incoming_rr_date_" + ObjectSuffix ).prop('disabled', false);
    //   jQuery("#text_incoming_received_by_" + ObjectSuffix).prop('disabled', false);
    //   jQuery("#text_incoming_submitted_by_" + ObjectSuffix ).prop('disabled', false);
    //   jQuery("#text_incoming_remarks_" + ObjectSuffix ).prop('disabled', false);

    //   jQuery("#text_incoming_rr_number_" + ObjectSuffix ).val('0001');
    //   jQuery("#text_incoming_rr_date_" + ObjectSuffix ).val('26-04-2022');
    //   jQuery("#text_incoming_received_by_" + ObjectSuffix).val('franklin 0ttores');
    //   jQuery("#text_incoming_submitted_by_" + ObjectSuffix ).val('jsooutuh');
    //   jQuery("#text_incoming_remarks_" + ObjectSuffix ).val('rtemakrjiedik');
    // };
    
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    return{
      init:function(pObjectSuffix,pCSRF_token){
        ObjectSuffix = pObjectSuffix;
        CSRF_token = pCSRF_token;
        table_name_documents = '#dt_documents_' + ObjectSuffix;

        // Hide the StickyToolbar
        MainApp.hide_APP_StickyToolbar();
        index_document_summary.get_bussiness_unit().then( function () {
          index_document_summary.init_data_table_documents().then( function () {
            index_document_summary.get_data_documents();
          });
        });

        index_document_summary.init_select2("#input_filter_bussiness_unit_" + ObjectSuffix, "ALL");
        index_document_summary.init_range_datepicker("#input_filter_memo_date_from_" + ObjectSuffix, "#input_filter_memo_date_to_" + ObjectSuffix, '#input_filter_memo_date_div_' + ObjectSuffix);
        
        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        let button_search = KTUtil.getById("button_search_"+ ObjectSuffix);
        KTUtil.addEvent(button_search, "click", function() {
          KTUtil.btnWait(button_search, "spinner spinner-center spinner-white", " ");
          jQuery("#button_search_"+ ObjectSuffix).prop('disabled', true);
          index_document_summary.get_data_documents().then( function () {
            KTUtil.btnRelease(button_search);
            jQuery("#button_search_"+ ObjectSuffix).prop('disabled', false);
          });
        });

        jQuery(`#button_print_report_${ObjectSuffix}`).on('click',async function() {
          await axios('{{url('/')}}/headOffice/archive/documents/print/summaryReport', {
            method: "post",
            headers: {
              'Content-type': 'application/json',
              'Authorization': `Bearer ${local_timeout_key_interval}|${web_registry_value}`
            }
          }).then(response => {
            AppUtility.open_window(response.data.data,'emp', CSRF_token);
          }).catch(error => { console.log(error); });
        });
      },

      // -------------------------------------------------------------------------------------
      // -- DATA TABLES ----------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_data_table_documents : async function() {
        dt_documents = $(table_name_documents).DataTable({
          dom: 'Blfrtip',
          buttons: ['copy','csv','excel','pdf','print'],
          responsive: false,
          Destroy:true,
          paging: true,
          searching: true,
          scrollY: 500,
          scrollX: true,
          pageLength: 50,
          lengthMenu: [[5,30,50,100,250,500,-1], [5,30,50,100,250,500,"All"]],
          order: [[0,'asc']],
          columns:[
            { data: "ho_document_id", title: "<b> # </b>"},
            { data: "control_no", title: "<b> ARR </b>"},
            { data: "archive_no", title: "<b class='text-nowrap'> ARCHIVE NO. </b>"},
            { data: "category", title: "<b> CATEGORY </b>"},
            { data: "business_unit", title: '<b data-toggle="tooltip" data-theme="dark" title="BU"> BUSINESS UNIT </b>'},
            { data: "branch_name", title: "<b> BRANCH </b>"},
            { data: "ref_no", title: "<b> REFERENCE NO. </b>"},
            { data: "memo_date", title: "<b class='text-nowrap'> REF. DATE </b>"},
            { data: "subject", title: "<b> SUBJECT </b>"},
            { data: "date_effectivity", title: "<b> DATE EFFECTIVITY </b>"},
            { data: "date_expiration", title: "<b> DATE EXPIRATION </b>"},
            { data: "status", title: "<b> STATUS </b>"},
            { data: "date_deactivated", title: "<b> DATE DEACTIVATION </b>"},
            { data: "deactivated_by", title: "<b> DEACTIVATED BY </b>"},
            { data: "deactivation_reason", title: "<b> DEACTIVATION REASON </b>"},
            { data: "ho_document_id", title: "<b> ATTACHMENT </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, searchable: false,
              render: function (data, type, row, meta) {
                return meta.row + 1;
              }
            },
            { targets: [1], width: 100, searchable: true },
            { targets: [2], width: 100,
              render: function (data, type, row, meta) {
                return `
                  <button type="button" class="btn btn-link-primary font-weight-bold"
                    onclick="javascript:MainApp.setPage(this);"
                    attr-href="{{url('/')}}/headOffice/archive/document/show/`+row.ho_document_id+`"
                    title="Click to show details">`
                    + data +
                  `</button>`;
              }
            },
            { targets: [3], width: 50, className: "text-nowrap",
              render: function (data, type, row, meta) {
                if (data == 'OTHERS') return `<button class="btn btn-warning" id="button_change_category" title='Open group'> ${data} </button>`;
                else return data;
              }
            },
            { targets: [4], width: 5, className: "text-nowrap",
              render : function (data, type, row, meta) {
                return `<span data-container="body" data-toggle="popover" data-placement="top" data-content="${row.business_unit_code}"> ${data} </span>`;
              }
            },
            { targets: [5], className: "text-nowrap" },
            { targets: [6], className: "text-nowrap" },
            { targets: [7], width: 100,
              render : function (data, type, row, meta) {
                return `<span data-toggle="tooltip" data-theme="dark" title="Year-Month-Day">`+moment(data).format('Y-MM-DD')+`</span>`;
              }
            },
            { targets: [8], className: "text-nowrap" },
            { targets: [9], width: 100,
              render : function (data, type, row, meta) {
                return `<span data-toggle="tooltip" data-theme="dark" title="Year-Month-Day">`+moment(data).format('Y-MM-DD')+`</span>`;
              }
            },
            { targets: [10], width: 100,
              render : function (data, type, row, meta) {
                let output = (data) ? `<span data-toggle="tooltip" data-theme="dark" title="Year-Month-Day">`+moment(data).format('Y-MM-DD')+`</span>`:'<em class="text-info">(null)</em>';
                return output;
              }
            },
            { targets: [11], width: 5,
              render: function (data, type, row, meta) {
                let status_color = ((data === 'ACTIVE') ? 'success' : ((data === 'PENDING') ? 'warning' : ((data === 'EXPIRED') ? 'primary':'danger')));
                return `<span class="label label-lg label-light-`+status_color+` label-inline">`
                    + (jQuery.inArray(data,['','PENDING','ACTIVE','EXPIRED','DEACTIVATED']) ? data : 'ERROR') +
                  `</span>`;
              }
            },
            { targets: [15], width: 5,
              render: function (data, type, row, meta) {
                return `
                  <div class="btn-group btn-group-sm" role="group" aria-label="First group">
                    <button class="btn btn-light-primary btn-icon" id="button_document_attachment" title='Open group'> ${data} </button>
                  </div>
                `;
              }
            }
          ]
          ,
          initComplete: function() {
            var $buttons = $('.dt-buttons').hide();
            $('#export_excel_old_' + ObjectSuffix).on('click', function() {
              console.log('copiued!');
              $buttons.find('.buttons-excel').click();
              // .buttons-copy
            });
           } 
        });
        dt_documents.columns.adjust().draw();
        index_document_summary.action_dt_documents();

      },
      
      fill_data_table_documents:function(pData) {
        dt_documents.search('').columns().search('').clear().draw();
        dt_documents.rows.add(pData).draw(true);
      },

      action_dt_documents: async () => {
        $(`${table_name_documents} tbody`).on('click',"button#button_document_attachment", async function(e){
          var nRow = $(this).parents('tr')[0];
          var aData = dt_documents.row( nRow ).data();

          $(`#div_body_modal_attachment_${ObjectSuffix}`).html('');

          var files = await index_document_summary.get_data_document_attachments(aData.ho_document_id);
          console.log(files);
          $(files.data.data.HO_Archive_Document_Get_Files).each(function( index, value ) {
            let images = ['','image/jpeg','image/png'];
            let file_type = (value.file_type === 'application/pdf') ? 'pdf': (($.inArray(value.file_type, images) ? 'jpg': 'file'));
            $(`#div_body_modal_attachment_${ObjectSuffix}`).append(`
              <div class="col-xl-3 col-lg-6 col-md-4 col-sm-12 mb-3">
                <div class="card card-custom card-stretch border">
                  <div class="card-body">
                    <a href="javascript:void(0);" onclick="javascript:index_document_summary.open_file(this, ${value.ho_document_id});" attr-public_path="`+ value.public_path + `" attr-file_tpye="`+file_type + `">
                      <div class="d-flex flex-column align-items-center">
                        <img alt="" class="max-h-65px mb-8" src="assets/media/svg/files/`+file_type+`.svg" />
                        <p class="font-weight-bolder font-size-md text-dark-50 mb-0">`+value.title+`</p>
                        <p class="font-weight-lighter font-size-sm text-dark-50 mb-0">`+ value.file_name +`</p>
                        <p class="font-weight-light font-size-xm text-break text-dark-50">`+value.file_size+`</p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            `);
          });
          $(`#div_modal_attachment_${ObjectSuffix}`).modal('toggle');
        });

        $(`${table_name_documents} tbody`).on('click',"button#button_change_category", async function(e){
          var nRow = $(this).parents('tr')[0];
          var aData = dt_documents.row( nRow ).data();

          let inputOptionTitle = {};

          await get_data_api_document_categories().then( response => {
            if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
            else {
              $(response.data.data.HO_Archive_Category_Main).each(function( index, value ) {
                let inputOptions = {};
                $(value.Categories).each(function( index2, value2 ) { inputOptions[value2.cat_item_code] = value2.cat_item_name; });
                inputOptionTitle[value.category] = inputOptions;
              });
            }
          });

          Swal.fire({
            title: 'Select Category',
            input: 'select',
            inputOptions: inputOptionTitle,
            inputPlaceholder: 'Select new category',
            showCancelButton: true,
            inputValidator: (value) => {
              return new Promise((resolve) => {
                if (!value) resolve('You need to select something');
                else resolve()
              })
            }
          }).then(async response => {
            if (response.isConfirmed) {
              await pfn_api(`{{ route('z011.files.update_category', ['category_id' => ':category_id', 'file_id' => ':file_id' ]) }}`
                  .replace(':category_id', response.value)
                  .replace(':file_id', aData.ho_document_id)
              ).then( response => {
                console.log('response for file controller');
                console.log(response);
                // if (!response.data.success) Swal.fire({ title: "ERROR", text: response.data.message, icon: 'error' });
                // else Swal.fire({ title: "UPDATED!", icon: 'success' });
              }).catch( error => { console.log(error); });
            }
          });
          
        });
      },

      open_file : function (obj, p_document_id) {
        if ($(obj).attr('attr-file_tpye') === 'pdf') AppUtility.open_window($(obj).attr('attr-public_path'),'ho_docs',CSRF_token,"1", 'HO_Archive', 'HO-DOCS', p_document_id);
        else AppUtility.open_window_images($(obj).attr('attr-public_path'),'ho_docs',CSRF_token,"1", 'HO_Archive', 'HO-DOCS', p_document_id);
      },

      // -------------------------------------------------------------------------------------
      // -- DATES ----------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      init_datepicker : function (pDateId, endDate = 0) {
        jQuery(pDateId).datepicker({
          // todayBtn: "linked",
          clearBtn: false,
          todayHighlight: true,
          autoclose: false,
          changeMonth: false,
          changeYear: false, 
          format: 'mm/dd/yyyy',
          orientation: "bottom auto",
          endDate: moment().add(endDate, 'months').endOf('month').format('MM/DD/Y')
        });
      },

      init_range_datepicker : function (pFrom, pTo, pDateRange) {
        let maxDate = moment().endOf('day');
        let start = moment().subtract(6, 'months');
        let end = maxDate;

        $(pFrom).val( start.format('MM/DD/YYYY'));
        $(pTo).val( end.format('MM/DD/YYYY'));
        $(pDateRange).daterangepicker({
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), maxDate],
            'Last 30 Days': [moment().subtract(29, 'days'), maxDate],
            'Last 3 Months':[moment().subtract(3, 'months'), maxDate],
            'Last 6 Months':[moment().subtract(6, 'months'), maxDate],
            'Last 1 Year':[moment().subtract(1, 'year'), maxDate],
            'This Month': [moment().startOf('month'), maxDate],
            'This Year': [moment().startOf('year'), maxDate],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
          },
          showDropdowns: true,
          linkedCalendars: false, 
          // rangeSelectionColor: 'primary',
          buttonClasses: 'btn',
          applyClass: 'btn-primary',
          cancelClass: 'btn-secondary',
          alwaysShowCalendars: false,
          startDate: start,
          endDate: end,
          maxDate: maxDate
        }, function(start, end, label) {
          $(pFrom).val(start.format('MM/DD/YYYY'));
          $(pTo).val(end.format('MM/DD/YYYY'));
        });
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

      // -------------------------------------------------------------------------------------
      // -- GET DATA (API) -------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_data_documents : async function () {
        get_reference_number = jQuery("#input_filter_reference_number_" + ObjectSuffix).val();
        get_subject = jQuery("#input_filter_subject_" + ObjectSuffix).val();
        
        get_visibility = jQuery("#input_filter_visibility_" + ObjectSuffix).val();
        get_visibility = (get_visibility.trim()) ? get_visibility : null;
        get_bussiness_unit = jQuery("#input_filter_bussiness_unit_" + ObjectSuffix).val();
        get_memo_date_from = jQuery("#input_filter_memo_date_from_" + ObjectSuffix).val();
        get_memo_date_to = jQuery("#input_filter_memo_date_to_" + ObjectSuffix).val();

        await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query{
              HO_Archive_Document_Lists(
                date_from:"`+moment(get_memo_date_from).format('Y-MM-DD')+`"
                date_to:"`+moment(get_memo_date_to).format('Y-MM-DD')+`"
                subject:"`+get_subject+`"
                ref_no: "`+get_reference_number+`"
                file_visibility: `+get_visibility+`
                business_unit_code: `+get_bussiness_unit+`
                first:10000
                page:1
                order_by:[{column:"hoDoc.created_at", order:DESC}]
              ){
                paginatorInfo{ count, currentPage, total}
                data{ ho_document_id, control_no, archive_no, category, business_unit, business_unit_code, branch_name, ref_no, memo_date, subject, file_visibility, subject, date_effectivity, date_expiration, status, date_deactivated, deactivated_by, deactivation_reason }
              }
            }`
          })
        }).then(response => {
          if (response.data.errors) Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          else index_document_summary.fill_data_table_documents(response.data.data.HO_Archive_Document_Lists.data);
        }).catch(error => { console.log(error); });
      },

      get_data_document_attachments : async function (pHO_id) {
        return await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query{
              HO_Archive_Document_Get_Files(
                ho_document_id: ${pHO_id}
              ){
                ho_document_id,
                file_name,
                orig_file_name,
                file_size,
                file_type,
                icon,
                viewable,
                public_path
              }
            }`
          })
        }).catch(error => { console.log(error); });
      },

      get_bussiness_unit : async function () {
        await axios('{{url('/')}}/portal-gql-api/public/LYRApiGQL@2022', {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            query: `query {
              BusinessUnits { bu_code, bu_code_alpha, business_unit }
            }`
          })
        }).then(response => {
          if (response.data.errors) {
            Swal.fire({ title: "ERROR", text: response.data.errors[0].message, icon: 'error' });
          } else {
            $(response.data.data.BusinessUnits).each(function( index, value ) {
              $('#input_filter_bussiness_unit_' + ObjectSuffix).append(`<option value="`+value.bu_code+`">`+value.business_unit+`</option>`); 
            });
          }
        }).catch(error => { console.log(error); });
      }
    };
  }();
</script>

<script type="text/javascript">
  index_document_summary.init("{{$ObjectSuffix}}","{{csrf_token()}}");
  try{
    document.title = "{{ config('app.project_name') }} | Documents Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>
