<div class="subheader py-2 {{ Metronic::printClasses('subheader', false) }}">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-1">
      <div class="d-flex align-items-baseline flex-wrap mr-5">
        <h5 class="text-dark font-weight-bold my-1 mr-5"> Legal Document Archive </h5>
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
          <li class="breadcrumb-item text-muted">
            <a href="javascript:;" class="text-muted" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folders"> Folders </a>
          </li>
          <li class="breadcrumb-item">
            <a href="javascript:;" class="text-primary" onclick="javascript:MainApp.setPage(this);" attr-href="{{url('/')}}/legal/archive/folders"> Summary </a>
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
        <!-- <li class="navi-item">
              <a href="#" class="navi-link">
                <span class="navi-icon"><i class="mdi mdi-file-powerpoint mdi-24px text-danger"></i></span>
                <span class="navi-text"> Export PDF </span>
              </a>
            </li> -->
          </ul>
        </div>
      </div>
    </div>
  </div>        
</div>
<div class="d-flex flex-column-fluid pb-40">
  <div class="container">
    <div class="card card-custom card-sticky">
      <div class="card-header" id="kt_card_header_{{$ObjectSuffix}}">
        <div class="form-group row col-lg-12 col-md-12 col-sm-12 pb-4 pt-4 m-0 pl-0 pr-0">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="search_input_folder_name_{{$ObjectSuffix}}"> Folder Name: </label>
            <input type="text" class="form-control" id="search_input_folder_name_{{$ObjectSuffix}}" maxlength="60" placeholder="ALL">
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="search_input_seller_name_{{$ObjectSuffix}}"> Seller Name: </label>
            <input type="text" class="form-control" id="search_input_seller_name_{{$ObjectSuffix}}" maxlength="60" placeholder="ALL">
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12">
            <label class="col-form-label" for="input_filter_created_date_from_{{$ObjectSuffix}}"> Range Date Created: </label>
            <div class="input-group" id="input_filter_created_date_div_{{$ObjectSuffix}}">
              <input type="text" class="form-control" id="input_filter_created_date_from_{{$ObjectSuffix}}" placeholder="From" readonly />
              <div class="input-group-append"><span class="input-group-text px-1"><i class="la la-calendar icon icon-2x"></i></span></div>
              <input type="text" class="form-control" id="input_filter_created_date_to_{{$ObjectSuffix}}" placeholder="To" readonly />
            </div>
          </div>
          <div class="col-lg-1 col-md-12 col-sm-12 d-flex justify-content-center align-items-end p-0">
            <button type="button" id="button_search_{{$ObjectSuffix}}" class="btn btn-primary mt-md-5 mt-sm-5 btn-block"> Search </button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-head-custom table-checkable table-hover table-sm dataTable dtr-inline" style="width:100%" id="table_folders_{{$ObjectSuffix}}"></table>
      </div>
    </div>
  </div>
</div>
 <!-- Modal -->
<div class="modal fade" id="div_modal_folder_details_{{$ObjectSuffix}}" data-backdrop="static"  role="dialog"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header ribbon ribbon-top ribbon-ver violet p-4">
        <div class="ribbon-target bg-info text-uppercase" id="text_lastupdate_{{$ObjectSuffix}}" style="top: -4px; right: 40px; width: 150px;"></div>
        <h5 class="modal-title text-white" id="modal_title_{{$ObjectSuffix}}"> Folder Info </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body" style="padding-top: 10px;padding-bottom: 10px;">
        <div class="row">
          <div class="col-6">
            <div class="form-group row">
              <div class="col-12">
                <label for="text_folder_name_{{$ObjectSuffix}}"> Folder Name </label>
                <input type="text" class="form-control" id="text_folder_name_{{$ObjectSuffix}}" disabled="disabled">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_seller_{{$ObjectSuffix}}"> Name Seller </label>
                <input type="text" class="form-control" id="text_seller_{{$ObjectSuffix}}" disabled="disabled">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_date_paid_{{$ObjectSuffix}}"> Actual Date Paid </label>
                <input type="text" class="form-control" id="text_date_paid_{{$ObjectSuffix}}" disabled="disabled">
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group row">
              <div class="col-12">
                <label for="text_location_of_property_{{$ObjectSuffix}}"> Location of Property </label>
                <textarea class="form-control" id="text_location_of_property_{{$ObjectSuffix}}" disabled="disabled" rows="6"></textarea>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-12">
                <label for="text_remarks_{{$ObjectSuffix}}"> Remarks </label>
                <input type="text" class="form-control" id="text_remarks_{{$ObjectSuffix}}" disabled="disabled">
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <h3 class="font-size-lg text-dark font-weight-bold mb-3"> DOCUMENTS ATTACHED </h3>
            <div class="row">
              <div class="col-12">
                <table class="table table-separate table-head-custom border" style="width:100%" id="dt_folder_attached_documents_{{$ObjectSuffix}}">
                </table>
              </div>
            </div>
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
  var index_folder_summary = function(){
    // ----------------------------------------------------------------------------------------------
    // -- Namespace Global Variable
    // ----------------------------------------------------------------------------------------------
    let ObjectSuffix;
    let dt_folders;
    
    let get_input_filter_data_folder = async function () {
      return {
        folder_name: jQuery(`#search_input_folder_name_${ObjectSuffix}`).val(),
        seller_name: jQuery(`#search_input_seller_name_${ObjectSuffix}`).val(),
        created_from: moment(jQuery(`#input_filter_created_date_from_${ObjectSuffix}`).val()),
        created_to: moment(jQuery(`#input_filter_created_date_to_${ObjectSuffix}`).val())
      };
    };
    
    // ----------------------------------------------------------------------------------------------
    // -- (End of) Namespace Global Variable
    // ----------------------------------------------------------------------------------------------

    return{
      init: function (pObjectSuffix) {
        ObjectSuffix = pObjectSuffix;
        
        index_folder_summary.initiate_page();

        // +++++ ON CLICK funtion ++++++++++++++++++++++++++++++ 
        jQuery("#button_search_" + ObjectSuffix).on('click', function () {
          index_folder_summary.get_folders().then( response => {
            index_folder_summary.fill_data_table_folders(response);
          });
        });

        // +++++ CHANGE function ++++++++++++++++++++++++++++++
      },

      // -------------------------------------------------------------------------------------
      // -- INIT PAGE ------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      initiate_page : async function () {
        // +++++ init dates ++++++++++++++++++++++++++++++++++++
        index_folder_summary.init_range_datepicker(`#input_filter_created_date_from_${ObjectSuffix}`, `#input_filter_created_date_to_${ObjectSuffix}`, `#input_filter_created_date_div_${ObjectSuffix}`);

        // +++++ init select +++++++++++++++++++++++++++++++++++
        
        // +++++ init tables +++++++++++++++++++++++++++++++++++
        index_folder_summary.init_data_table_folders().then( () => {
          index_folder_summary.get_folders().then( response => {
            index_folder_summary.fill_data_table_folders(response);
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
      init_data_table_folders : async function() {
        let table_name = `#table_folders_${ObjectSuffix}`;
        dt_folders = $(table_name).DataTable({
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
            { data: "group_id", title: "<b> # </b>"},
            { data: "name", title: "<b> FOLDER NAME </b>"},
            { data: "seller", title: "<b> SELLER </b>"},
            { data: "buyers", title: "<b> BUYER/S </b>"},
            { data: "location", title: "<b> LOCATION OF PROPERTY </b>"},
            { data: "actual_paid", title: "<b> DATE PAID </b>"},
            { data: "status", title: "<b> STATUS </b>"},
            { data: "lastupdate", title: "<b> LASTUPDATE </b>"}
          ],
          columnDefs:[
            { targets: [0], width: 5, className: "align-baseline", searchable: false, render: function (data, type, row, meta) { return meta.row + 1; }},
            { targets: [1], className: "text-nowrap align-baseline",
              render: function (data, type, row, meta) {
                return `
                  <button type="button" class="btn btn-link-primary font-weight-bold"
                    onclick="javascript:MainApp.setPage(this);" 
                    attr-href="{{url('/')}}/legal/archive/folder/show/${row.group_id}"
                    title="Click to show details">
                    ${data}
                  </button>`;
              }
            },
            { targets: [2], className: "text-nowrap align-baseline" },
            { targets: [3], className: "text-nowrap align-baseline",
              render: function (data, type, row, meta) {
                let li = '';
                jQuery.each( data, function( key, value ) { li += `<li class="text-hover-danger text-left">`+ value.name +`</li>`; });
                return '<ul class="text-left pl-5">'+li+'</ul>'
              }
            },
            { targets: [4], className: "text-nowrap align-baseline" },
            { targets: [5], className: "text-nowrap align-baseline",
              render: function(data, type, full, meta){ return moment(data).format('MMMM DD, Y'); }
            },
            { targets: [6], className: "text-nowrap align-baseline",
              render: function (data, type, row, meta) {
                let status_color = ((data === 'IN') ? 'success' : ((data === 'PENDING') ? 'warning' : ((data === 'EXPIRED') ? 'primary':'danger')));
                return `<span class="label label-lg label-light-${status_color} label-inline">`
                    + (jQuery.inArray(data,['','PENDING','ACTIVE','EXPIRED','DEACTIVATED']) ? data : 'ERROR') +
                  `</span>`;
              }
            },
            { targets: [7], className: "text-nowrap align-baseline", render: function(data, type, full, meta){ return moment(data).format('Y-MM-DD'); }}
          ],
          initComplete: function() {
            var $buttons = $('.dt-buttons').hide();
            $(`#export_excel_${ObjectSuffix}`).on('click', function() {
              console.log('copiued!');
              $buttons.find('.buttons-excel').click();
              // .buttons-copy
            });
          } 
        });
        dt_folders.columns.adjust().draw();
      },

      fill_data_table_folders : async function(pData) {
        dt_folders.search('').columns().search('').clear().draw();
        dt_folders.rows.add(pData).draw(true);
      },
      
      // -------------------------------------------------------------------------------------
      // -- INIT DATES ----------------------------------------------------------------------- 
      // -------------------------------------------------------------------------------------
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
      // -- FOR API --------------------------------------------------------------------------
      // -------------------------------------------------------------------------------------
      get_folders : async function () {
        let data = [], input_filter = await get_input_filter_data_folder();
        await axios("{{url('/')}}/legal/archive/folders", {
          method: "post",
          headers: {
            'Content-type': 'application/json',
            'Authorization': "Bearer " + local_timeout_key_interval+"|"+web_registry_value
          },
          data: JSON.stringify({
            folder_name: input_filter.folder_name,
            seller_name: input_filter.seller_name,
            status: '',
            created_from: input_filter.created_from,
            created_to: input_filter.created_to
          })
        }).then(response => {
          $.each(response.data.data, function( index, value ) {
            data.push(value);
          });
        }).catch(error => { console.log(error); });
        return data;
      }
    };
  }();
</script>

<script type="text/javascript">
  index_folder_summary.init("{{$ObjectSuffix}}");
  try{
    document.title = "{{ config('app.project_name') }} | Document Summary";
    $("#hidden_page_load").val("document");
  }catch(e){MainApp.alertErrorBasic(e);}
</script>